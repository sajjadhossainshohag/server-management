<?php

namespace App\Services;

use App\Models\Deployment;
use App\Models\Site;
use RuntimeException;

class DeploySiteWorkflow
{
    public function __construct(
        private readonly ServerConnectionService $connection,
        private readonly ActivityLogRecorder $activity,
        private readonly NginxConfigBuilder $nginxConfigBuilder,
    ) {
    }

    public function run(Deployment $deployment): Deployment
    {
        $site = $deployment->site;
        $server = $site->server;
        $releaseName = now()->format('YmdHis').'-'.substr(sha1((string) now()->timestamp), 0, 8);
        $releasePath = "{$site->deploy_path}/releases/{$releaseName}";
        $sharedPath = "{$site->deploy_path}/shared";
        $currentPath = "{$site->deploy_path}/current";
        $previousPath = $deployment->previous_path ?: $currentPath;

        $commands = [
            'Create release directories' => "mkdir -p {$site->deploy_path}/releases {$sharedPath}/storage/app {$sharedPath}/storage/framework {$sharedPath}/storage/logs",
            'Fetch repository' => "if [ ! -d {$site->deploy_path}/repo ]; then git clone {$site->repository} {$site->deploy_path}/repo; fi && cd {$site->deploy_path}/repo && git fetch --all && git checkout {$site->branch} && git pull origin {$site->branch}",
            'Create release' => "cp -R {$site->deploy_path}/repo {$releasePath}",
            'Link shared storage' => "rm -rf {$releasePath}/storage && ln -s {$sharedPath}/storage {$releasePath}/storage",
            'Write environment' => "cat > {$sharedPath}/.env <<'EOF'\n{$site->environment}\nEOF\nln -sfn {$sharedPath}/.env {$releasePath}/.env",
            'Install Composer dependencies' => "cd {$releasePath} && composer install --no-interaction --prefer-dist --optimize-autoloader",
            'Cache Laravel metadata' => "cd {$releasePath} && php artisan config:cache && php artisan route:cache && php artisan view:cache",
            'Optional build hooks' => $this->buildOptionalBuildCommand($site, $releasePath),
            'Pre-switch health checks' => "test -f {$releasePath}/artisan && test -d {$releasePath}/public",
            'Atomic switch current release' => "ln -sfn {$releasePath} {$currentPath}",
            'Reload services' => "sudo systemctl reload nginx && sudo systemctl reload php{$site->php_version}-fpm",
        ];

        if ($deployment->migration_mode) {
            $commands = array_slice($commands, 0, 7, true) + [
                'Run migrations' => "cd {$releasePath} && php artisan migrate --force",
            ] + array_slice($commands, 7, null, true);
        }

        $deployment->update([
            'status' => 'running',
            'started_at' => now(),
            'release_name' => $releaseName,
            'branch' => $site->branch,
            'current_path' => $releasePath,
            'previous_path' => $previousPath,
        ]);

        try {
            foreach ($commands as $name => $command) {
                if ($command === '') {
                    continue;
                }

                $step = $deployment->steps()->create([
                    'name' => $name,
                    'status' => 'running',
                    'started_at' => now(),
                ]);

                $result = $this->connection->run($server, $command);

                $step->update([
                    'status' => $result->successful() ? 'succeeded' : 'failed',
                    'output' => $result->output,
                    'error_output' => $result->errorOutput,
                    'finished_at' => now(),
                ]);

                if (! $result->successful()) {
                    throw new RuntimeException("Deployment step failed: {$name}");
                }
            }

            $site->update([
                'observed_state' => array_merge($site->observed_state ?? [], [
                    'nginx_config' => $this->nginxConfigBuilder->build($site),
                    'active_release' => $releasePath,
                ]),
            ]);

            $deployment->update([
                'status' => 'succeeded',
                'summary' => 'Deployment completed with an atomic release switch.',
                'finished_at' => now(),
            ]);
        } catch (\Throwable $e) {
            $this->rollback($deployment, $previousPath, $server);

            $deployment->update([
                'status' => 'failed',
                'summary' => $e->getMessage(),
                'rollback_performed' => true,
                'finished_at' => now(),
            ]);

            throw $e;
        }

        return $deployment->fresh('steps');
    }

    private function rollback(Deployment $deployment, string $previousPath, \App\Models\Server $server): void
    {
        $rollbackStep = $deployment->steps()->create([
            'name' => 'Rollback release',
            'status' => 'running',
            'started_at' => now(),
        ]);

        $result = $this->connection->run($server, "ln -sfn {$previousPath} {$deployment->site->deploy_path}/current");

        $rollbackStep->update([
            'status' => $result->successful() ? 'succeeded' : 'failed',
            'output' => $result->output,
            'error_output' => $result->errorOutput,
            'finished_at' => now(),
        ]);
    }

    private function buildOptionalBuildCommand(Site $site, string $releasePath): string
    {
        $commands = [];

        if ($site->install_node_dependencies) {
            $commands[] = "cd {$releasePath} && npm ci && npm run build";
        }

        if ($site->deploy_script_enabled && filled($site->deploy_script)) {
            $commands[] = "cd {$releasePath} && {$site->deploy_script}";
        }

        return implode(' && ', $commands);
    }
}

<?php

namespace App\Livewire\Pages\Sites;

use App\Jobs\RunSiteDeployment;
use App\Livewire\Pages\Concerns\InteractsWithCurrentTeam;
use App\Models\Deployment;
use App\Models\Server;
use App\Models\Site;
use App\Services\ActivityLogRecorder;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    use InteractsWithCurrentTeam;

    public string $name = '';
    public string $domain = '';
    public string $repository = '';
    public string $branch = 'main';
    public string $deploy_path = '';
    public string $php_version = '8.3';
    public string $environment = "APP_NAME=Forge\nAPP_ENV=production\nAPP_KEY=\n";
    public bool $run_migrations = false;
    public bool $install_node_dependencies = false;
    public bool $deploy_script_enabled = false;
    public string $deploy_script = '';
    public ?int $server_id = null;

    public function createSite(ActivityLogRecorder $activity): void
    {
        $this->ensurePermission('sites.manage');

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'domain' => ['required', 'string', 'max:255'],
            'repository' => ['required', 'string', 'max:255'],
            'branch' => ['required', 'string', 'max:255'],
            'deploy_path' => ['required', 'string', 'max:255'],
            'php_version' => ['required', 'string', 'max:10'],
            'environment' => ['required', 'string'],
            'run_migrations' => ['boolean'],
            'install_node_dependencies' => ['boolean'],
            'deploy_script_enabled' => ['boolean'],
            'deploy_script' => ['nullable', 'string'],
            'server_id' => ['required', 'exists:servers,id'],
        ]);

        $site = Site::create([
            ...$validated,
            'team_id' => $this->currentTeam()->id,
            'created_by' => auth()->id(),
            'desired_state' => [
                'zero_downtime' => true,
                'ssl' => 'letsencrypt',
            ],
            'observed_state' => [],
        ]);

        $activity->record('site.created', $this->currentTeam(), auth()->user(), $site, [
            'domain' => $site->domain,
            'branch' => $site->branch,
        ]);

        $this->reset(['name', 'domain', 'repository', 'branch', 'deploy_path', 'php_version', 'environment', 'run_migrations', 'install_node_dependencies', 'deploy_script_enabled', 'deploy_script', 'server_id']);
        $this->branch = 'main';
        $this->php_version = '8.3';
        $this->environment = "APP_NAME=Forge\nAPP_ENV=production\nAPP_KEY=\n";
    }

    public function deploy(int $siteId, ActivityLogRecorder $activity): void
    {
        $this->ensurePermission('deployments.manage');

        $site = Site::where('team_id', $this->currentTeam()->id)->findOrFail($siteId);
        $deployment = Deployment::create([
            'site_id' => $site->id,
            'team_id' => $this->currentTeam()->id,
            'triggered_by' => auth()->id(),
            'status' => 'pending',
            'migration_mode' => $site->run_migrations,
        ]);

        RunSiteDeployment::dispatch($deployment->id);

        $activity->record('deployment.requested', $this->currentTeam(), auth()->user(), $site, [
            'deployment_uuid' => $deployment->uuid,
        ]);
    }

    public function render()
    {
        $team = $this->currentTeam();

        return view('livewire.pages.sites.index', [
            'sites' => Site::with(['server', 'deployments' => fn ($query) => $query->latest()->limit(1)])
                ->where('team_id', $team->id)
                ->latest()
                ->get(),
            'servers' => Server::where('team_id', $team->id)->orderBy('name')->get(),
        ]);
    }
}

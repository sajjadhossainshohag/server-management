<?php

namespace App\Services;

use App\Models\Server;
use App\Models\ServerProvisioningRun;
use RuntimeException;

class ProvisionServerWorkflow
{
    public function __construct(
        private readonly ServerConnectionService $connection,
        private readonly ActivityLogRecorder $activity,
    ) {
    }

    public function run(ServerProvisioningRun $run): ServerProvisioningRun
    {
        $server = $run->server;

        $steps = [
            'Validate SSH connectivity' => 'echo connected',
            'Detect OS version' => 'lsb_release -rs',
            'Install runtime packages' => 'sudo apt-get update && sudo apt-get install -y nginx supervisor redis-server',
            'Verify services' => 'sudo systemctl is-active nginx && sudo systemctl is-active redis-server',
        ];

        $run->update([
            'status' => 'running',
            'started_at' => now(),
        ]);

        try {
            foreach ($steps as $name => $command) {
                $step = $run->steps()->create([
                    'name' => $name,
                    'status' => 'running',
                    'started_at' => now(),
                ]);

                $result = $this->connection->run($server, $command);

                $step->update([
                    'status' => $result->successful() ? 'succeeded' : 'failed',
                    'output' => $this->activity->maskSensitiveValues(['output' => $result->output])['output'] ?? $result->output,
                    'error_output' => $result->errorOutput,
                    'finished_at' => now(),
                ]);

                if (! $result->successful()) {
                    throw new RuntimeException("Provisioning step failed: {$name}");
                }

                if ($name === 'Detect OS version') {
                    $server->forceFill([
                        'os_name' => 'Ubuntu',
                        'os_version' => trim($result->output),
                    ])->save();
                }
            }

            $server->update([
                'status' => 'ready',
                'last_seen_at' => now(),
                'observed_state' => array_merge($server->observed_state ?? [], ['provisioned' => true]),
            ]);

            $run->update([
                'status' => 'succeeded',
                'summary' => 'Provisioning completed successfully.',
                'finished_at' => now(),
            ]);
        } catch (\Throwable $e) {
            $server->update(['status' => 'failed']);

            $run->update([
                'status' => 'failed',
                'summary' => $e->getMessage(),
                'finished_at' => now(),
            ]);

            throw $e;
        }

        return $run->fresh('steps');
    }
}

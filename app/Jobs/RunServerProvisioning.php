<?php

namespace App\Jobs;

use App\Models\ServerProvisioningRun;
use App\Services\ActivityLogRecorder;
use App\Services\ProvisionServerWorkflow;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class RunServerProvisioning implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly int $runId)
    {
    }

    public function handle(ProvisionServerWorkflow $workflow, ActivityLogRecorder $activity): void
    {
        $run = ServerProvisioningRun::findOrFail($this->runId);
        $workflow->run($run);

        $activity->record('server.provisioned', $run->team, $run->triggeredBy, $run->server, [
            'run_uuid' => $run->uuid,
            'status' => $run->status,
        ]);
    }
}

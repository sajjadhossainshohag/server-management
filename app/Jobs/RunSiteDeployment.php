<?php

namespace App\Jobs;

use App\Models\Deployment;
use App\Services\ActivityLogRecorder;
use App\Services\DeploySiteWorkflow;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class RunSiteDeployment implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly int $deploymentId)
    {
    }

    public function handle(DeploySiteWorkflow $workflow, ActivityLogRecorder $activity): void
    {
        $deployment = Deployment::findOrFail($this->deploymentId);
        $workflow->run($deployment);

        $activity->record('site.deployed', $deployment->team, $deployment->triggeredBy, $deployment->site, [
            'deployment_uuid' => $deployment->uuid,
            'status' => $deployment->status,
        ]);
    }
}

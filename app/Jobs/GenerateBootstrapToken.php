<?php

namespace App\Jobs;

use App\Models\Server;
use App\Models\User;
use App\Services\ActivityLogRecorder;
use App\Services\ServerBootstrapService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class GenerateBootstrapToken implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly int $serverId,
        public readonly ?int $userId = null,
    ) {
    }

    public function handle(ServerBootstrapService $bootstrapService, ActivityLogRecorder $activity): void
    {
        $server = Server::findOrFail($this->serverId);
        $user = $this->userId ? User::find($this->userId) : null;
        $token = $bootstrapService->issue($server, $user);

        $activity->record('bootstrap-token.generated', $server->team, $user, $server, [
            'token_uuid' => $token->uuid,
        ]);
    }
}

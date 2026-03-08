<?php

namespace App\Services;

use App\Contracts\RemoteCommandRunner;
use App\Models\Server;
use App\Support\RemoteCommandResult;
use RuntimeException;

class ServerConnectionService
{
    public function __construct(private readonly RemoteCommandRunner $runner)
    {
    }

    public function run(Server $server, string $command): RemoteCommandResult
    {
        if (! $server->sshKey) {
            throw new RuntimeException('Server does not have an SSH key assigned.');
        }

        return $this->runner->run($server, $server->sshKey, $command);
    }
}

<?php

namespace App\Contracts;

use App\Models\Server;
use App\Models\SshKey;
use App\Support\RemoteCommandResult;

interface RemoteCommandRunner
{
    public function run(Server $server, SshKey $sshKey, string $command): RemoteCommandResult;
}

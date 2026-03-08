<?php

namespace App\Services;

use App\Contracts\RemoteCommandRunner;
use App\Models\Server;
use App\Models\SshKey;
use App\Support\RemoteCommandResult;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

class ProcessRemoteCommandRunner implements RemoteCommandRunner
{
    public function run(Server $server, SshKey $sshKey, string $command): RemoteCommandResult
    {
        $keyFile = storage_path('app/private/'.md5($sshKey->uuid).'.pem');

        File::ensureDirectoryExists(dirname($keyFile));
        File::put($keyFile, $sshKey->private_key);
        @chmod($keyFile, 0600);

        $process = new Process([
            'ssh',
            '-i',
            $keyFile,
            '-o',
            'StrictHostKeyChecking=no',
            '-p',
            (string) $server->port,
            "{$server->username}@{$server->host}",
            $command,
        ]);

        $process->run();

        return new RemoteCommandResult(
            command: $command,
            exitCode: $process->getExitCode() ?? 1,
            output: $process->getOutput(),
            errorOutput: $process->getErrorOutput(),
        );
    }
}

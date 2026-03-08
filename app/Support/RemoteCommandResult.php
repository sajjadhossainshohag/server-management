<?php

namespace App\Support;

class RemoteCommandResult
{
    public function __construct(
        public readonly string $command,
        public readonly int $exitCode,
        public readonly string $output = '',
        public readonly string $errorOutput = '',
    ) {
    }

    public function successful(): bool
    {
        return $this->exitCode === 0;
    }
}

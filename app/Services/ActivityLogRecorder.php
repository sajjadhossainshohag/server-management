<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ActivityLogRecorder
{
    public function record(string $action, ?Team $team = null, ?User $user = null, ?Model $subject = null, array $metadata = []): ActivityLog
    {
        return ActivityLog::create([
            'team_id' => $team?->id,
            'user_id' => $user?->id,
            'action' => $action,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'metadata' => $this->maskSensitiveValues($metadata),
        ]);
    }

    public function maskSensitiveValues(array $metadata): array
    {
        array_walk_recursive($metadata, function (&$value, $key): void {
            if (! is_string($value)) {
                return;
            }

            if (str_contains(strtolower((string) $key), 'password')
                || str_contains(strtolower((string) $key), 'private')
                || str_contains(strtolower((string) $key), 'token')
                || str_contains(strtolower((string) $key), 'environment')) {
                $value = '***';
            }
        });

        return $metadata;
    }
}

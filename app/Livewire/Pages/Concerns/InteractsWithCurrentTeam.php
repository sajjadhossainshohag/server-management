<?php

namespace App\Livewire\Pages\Concerns;

use App\Models\Team;
use Illuminate\Support\Facades\Auth;

trait InteractsWithCurrentTeam
{
    public function currentTeam(): Team
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        abort_unless($user, 403);

        $team = $user->resolveCurrentTeam();

        abort_unless($team, 403);

        return $team;
    }

    public function ensurePermission(string $permission, ?Team $team = null): void
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        abort_unless($user && $user->canTeam($permission, $team ?? $this->currentTeam()), 403);
    }
}

<?php

namespace App\Livewire\Pages\Teams;

use App\Livewire\Pages\Concerns\InteractsWithCurrentTeam;
use App\Models\Team;
use App\Services\ActivityLogRecorder;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Settings extends Component
{
    use InteractsWithCurrentTeam;

    public string $name = '';

    public function mount(): void
    {
        $this->name = $this->currentTeam()->name;
    }

    public function save(ActivityLogRecorder $activity): void
    {
        $this->ensurePermission('teams.manage');

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $team = $this->currentTeam();
        $team->update($validated);

        $activity->record('team.updated', $team, auth()->user(), $team, $validated);
    }

    public function switchTeam(int $teamId): void
    {
        $team = Team::findOrFail($teamId);
        auth()->user()->switchTeam($team);
        $this->redirectRoute('dashboard', navigate: true);
    }

    public function render()
    {
        $user = auth()->user();

        return view('livewire.pages.teams.settings', [
            'teams' => $user->teams()->orderBy('name')->get(),
            'members' => $this->currentTeam()->teamMembers()->with('user')->get(),
        ]);
    }
}

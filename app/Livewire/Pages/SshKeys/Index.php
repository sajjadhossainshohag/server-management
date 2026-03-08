<?php

namespace App\Livewire\Pages\SshKeys;

use App\Livewire\Pages\Concerns\InteractsWithCurrentTeam;
use App\Models\SshKey;
use App\Services\ActivityLogRecorder;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    use InteractsWithCurrentTeam;

    public string $name = '';
    public string $public_key = '';
    public string $private_key = '';

    public function save(ActivityLogRecorder $activity): void
    {
        $this->ensurePermission('ssh-keys.manage');

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'public_key' => ['required', 'string'],
            'private_key' => ['required', 'string'],
        ]);

        $sshKey = SshKey::create([
            ...$validated,
            'team_id' => $this->currentTeam()->id,
            'created_by' => auth()->id(),
            'fingerprint' => sha1($validated['public_key']),
        ]);

        $activity->record('ssh-key.created', $this->currentTeam(), auth()->user(), $sshKey, [
            'name' => $sshKey->name,
            'fingerprint' => $sshKey->fingerprint,
        ]);

        $this->reset(['name', 'public_key', 'private_key']);
    }

    public function render()
    {
        return view('livewire.pages.ssh-keys.index', [
            'sshKeys' => SshKey::where('team_id', $this->currentTeam()->id)->latest()->get(),
        ]);
    }
}

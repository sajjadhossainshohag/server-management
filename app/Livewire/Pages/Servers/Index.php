<?php

namespace App\Livewire\Pages\Servers;

use App\Jobs\RunServerProvisioning;
use App\Livewire\Pages\Concerns\InteractsWithCurrentTeam;
use App\Models\Server;
use App\Models\SshKey;
use App\Services\ActivityLogRecorder;
use App\Services\ServerBootstrapService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    use InteractsWithCurrentTeam;

    public string $name = '';
    public string $host = '';
    public int $port = 22;
    public string $username = 'forge';
    public string $region = '';
    public ?int $ssh_key_id = null;
    public ?string $issuedBootstrapCommand = null;

    public function createServer(ActivityLogRecorder $activity): void
    {
        $this->ensurePermission('servers.manage');

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'host' => ['required', 'ip'],
            'port' => ['required', 'integer', 'min:1', 'max:65535'],
            'username' => ['required', 'string', 'max:255'],
            'region' => ['nullable', 'string', 'max:255'],
            'ssh_key_id' => ['nullable', 'exists:ssh_keys,id'],
        ]);

        $server = Server::create([
            ...$validated,
            'team_id' => $this->currentTeam()->id,
            'created_by' => auth()->id(),
            'provider' => 'manual',
            'desired_state' => [
                'os' => 'ubuntu',
                'versions' => config('forge.supported_ubuntu_versions'),
                'services' => ['nginx', 'php', 'redis', 'supervisor'],
            ],
            'observed_state' => [],
        ]);

        $activity->record('server.created', $this->currentTeam(), auth()->user(), $server, $validated);

        $this->reset(['name', 'host', 'port', 'username', 'region', 'ssh_key_id']);
        $this->port = 22;
        $this->username = 'forge';
    }

    public function issueBootstrap(int $serverId, ServerBootstrapService $bootstrapService, ActivityLogRecorder $activity): void
    {
        $this->ensurePermission('servers.bootstrap');

        $server = Server::where('team_id', $this->currentTeam()->id)->findOrFail($serverId);
        $token = $bootstrapService->issue($server, auth()->user());

        $activity->record('server.bootstrap-issued', $this->currentTeam(), auth()->user(), $server, [
            'token_uuid' => $token->uuid,
        ]);

        $this->issuedBootstrapCommand = "curl -fsSL ".route('bootstrap.show', $token->token)." | sudo bash";
    }

    public function provision(int $serverId, ActivityLogRecorder $activity): void
    {
        $this->ensurePermission('servers.provision');

        $server = Server::where('team_id', $this->currentTeam()->id)->findOrFail($serverId);
        $run = $server->provisioningRuns()->create([
            'team_id' => $this->currentTeam()->id,
            'triggered_by' => auth()->id(),
            'status' => 'pending',
        ]);

        RunServerProvisioning::dispatch($run->id);

        $activity->record('server.provision-requested', $this->currentTeam(), auth()->user(), $server, [
            'run_uuid' => $run->uuid,
        ]);
    }

    public function render()
    {
        $team = $this->currentTeam();

        return view('livewire.pages.servers.index', [
            'servers' => Server::with('sshKey')
                ->where('team_id', $team->id)
                ->latest()
                ->get(),
            'sshKeys' => SshKey::where('team_id', $team->id)->latest()->get(),
        ]);
    }
}

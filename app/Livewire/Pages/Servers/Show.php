<?php

namespace App\Livewire\Pages\Servers;

use App\Livewire\Pages\Concerns\InteractsWithCurrentTeam;
use App\Models\Server;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Show extends Component
{
    use InteractsWithCurrentTeam;

    public Server $server;

    public function mount(Server $server): void
    {
        abort_unless($server->team_id === $this->currentTeam()->id, 404);
        $this->server = $server->load(['bootstrapTokens', 'provisioningRuns.steps', 'sites.deployments']);
    }

    public function render()
    {
        return view('livewire.pages.servers.show');
    }
}

<?php

namespace App\Livewire\Pages;

use App\Livewire\Pages\Concerns\InteractsWithCurrentTeam;
use App\Models\Deployment;
use App\Models\Server;
use App\Models\ServerProvisioningRun;
use App\Models\Site;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    use InteractsWithCurrentTeam;

    public function render()
    {
        $team = $this->currentTeam();

        return view('livewire.pages.dashboard', [
            'team' => $team,
            'stats' => [
                'servers' => Server::where('team_id', $team->id)->count(),
                'sites' => Site::where('team_id', $team->id)->count(),
                'deployments' => Deployment::where('team_id', $team->id)->count(),
                'healthyServers' => Server::where('team_id', $team->id)->where('status', 'ready')->count(),
            ],
            'latestProvisioningRuns' => ServerProvisioningRun::with('server')
                ->where('team_id', $team->id)
                ->latest()
                ->limit(5)
                ->get(),
            'latestDeployments' => Deployment::with('site')
                ->where('team_id', $team->id)
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}

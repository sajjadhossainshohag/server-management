<?php

namespace App\Livewire\Pages\Sites;

use App\Livewire\Pages\Concerns\InteractsWithCurrentTeam;
use App\Models\Site;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Show extends Component
{
    use InteractsWithCurrentTeam;

    public Site $site;

    public function mount(Site $site): void
    {
        abort_unless($site->team_id === $this->currentTeam()->id, 404);
        $this->site = $site->load(['server', 'deployments.steps']);
    }

    public function render()
    {
        return view('livewire.pages.sites.show');
    }
}

<?php

namespace App\Livewire\Pages\AuditLogs;

use App\Livewire\Pages\Concerns\InteractsWithCurrentTeam;
use App\Models\ActivityLog;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    use InteractsWithCurrentTeam;

    public function render()
    {
        $this->ensurePermission('audit-logs.view');

        return view('livewire.pages.audit-logs.index', [
            'logs' => ActivityLog::with('user')
                ->where('team_id', $this->currentTeam()->id)
                ->latest()
                ->limit(100)
                ->get(),
        ]);
    }
}

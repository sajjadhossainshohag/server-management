<?php

use App\Http\Controllers\BootstrapController;
use App\Livewire\Pages\AuditLogs\Index as AuditLogIndex;
use App\Livewire\Pages\Dashboard;
use App\Livewire\Pages\Servers\Index as ServerIndex;
use App\Livewire\Pages\Servers\Show as ServerShow;
use App\Livewire\Pages\Sites\Index as SiteIndex;
use App\Livewire\Pages\Sites\Show as SiteShow;
use App\Livewire\Pages\SshKeys\Index as SshKeyIndex;
use App\Livewire\Pages\Teams\Settings as TeamSettings;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::get('/bootstrap/{token}', [BootstrapController::class, 'show'])->name('bootstrap.show');
Route::post('/bootstrap/{token}/callback', [BootstrapController::class, 'callback'])->name('bootstrap.callback');

Route::get('dashboard', Dashboard::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::middleware(['auth', 'verified'])->group(function (): void {
    Route::get('teams/settings', TeamSettings::class)->name('teams.settings');
    Route::get('ssh-keys', SshKeyIndex::class)->name('ssh-keys.index');
    Route::get('servers', ServerIndex::class)->name('servers.index');
    Route::get('servers/{server:uuid}', ServerShow::class)->name('servers.show');
    Route::get('sites', SiteIndex::class)->name('sites.index');
    Route::get('sites/{site:uuid}', SiteShow::class)->name('sites.show');
    Route::get('audit-logs', AuditLogIndex::class)->name('audit-logs.index');
});

require __DIR__.'/auth.php';

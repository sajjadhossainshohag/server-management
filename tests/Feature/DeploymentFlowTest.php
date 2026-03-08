<?php

use App\Jobs\RunSiteDeployment;
use App\Livewire\Pages\Servers\Index as ServersIndex;
use App\Livewire\Pages\Sites\Index as SitesIndex;
use App\Models\ActivityLog;
use App\Models\Server;
use App\Models\Site;
use App\Models\SshKey;
use App\Models\User;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;

it('queues a deployment and records the audit log entry', function () {
    Queue::fake();

    $user = User::factory()->create();
    $team = $user->currentTeam;
    $sshKey = SshKey::factory()->create([
        'team_id' => $team->id,
        'created_by' => $user->id,
    ]);

    Livewire::actingAs($user)
        ->test(ServersIndex::class)
        ->set('name', 'Deploy Host')
        ->set('host', '172.16.0.8')
        ->set('port', 22)
        ->set('username', 'forge')
        ->set('ssh_key_id', $sshKey->id)
        ->call('createServer');

    $server = Server::where('team_id', $team->id)->firstOrFail();

    Livewire::actingAs($user)
        ->test(SitesIndex::class)
        ->set('name', 'marketing-app')
        ->set('domain', 'marketing.test')
        ->set('repository', 'git@github.com:example/marketing.git')
        ->set('branch', 'main')
        ->set('deploy_path', '/home/forge/marketing')
        ->set('php_version', '8.3')
        ->set('environment', "APP_NAME=Forge\nAPP_ENV=production")
        ->set('server_id', $server->id)
        ->call('createSite');

    $site = Site::where('team_id', $team->id)->firstOrFail();

    Livewire::actingAs($user)
        ->test(SitesIndex::class)
        ->call('deploy', $site->id);

    Queue::assertPushed(RunSiteDeployment::class);

    expect(ActivityLog::where('team_id', $team->id)->where('action', 'deployment.requested')->exists())->toBeTrue();
});

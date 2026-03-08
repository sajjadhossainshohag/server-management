<?php

use App\Models\Server;
use App\Models\SshKey;
use App\Models\User;

it('prevents users from viewing another teams server detail page', function () {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();

    $sshKey = SshKey::factory()->create([
        'team_id' => $owner->currentTeam->id,
        'created_by' => $owner->id,
    ]);

    $server = Server::create([
        'team_id' => $owner->currentTeam->id,
        'ssh_key_id' => $sshKey->id,
        'created_by' => $owner->id,
        'name' => 'Private Node',
        'host' => '10.0.0.9',
        'port' => 22,
        'username' => 'forge',
        'provider' => 'manual',
        'desired_state' => ['os' => 'ubuntu'],
        'observed_state' => [],
    ]);

    $this->actingAs($intruder)
        ->get(route('servers.show', $server))
        ->assertNotFound();
});

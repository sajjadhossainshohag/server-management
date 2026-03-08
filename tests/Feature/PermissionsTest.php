<?php

use App\Livewire\Pages\Servers\Index as ServersIndex;
use App\Models\TeamMember;
use App\Models\User;
use Livewire\Livewire;

it('blocks viewer role members from creating servers', function () {
    $owner = User::factory()->create();
    $viewer = User::factory()->create();

    TeamMember::create([
        'team_id' => $owner->currentTeam->id,
        'user_id' => $viewer->id,
        'role' => 'viewer',
    ]);

    $viewer->switchTeam($owner->currentTeam);

    Livewire::actingAs($viewer)
        ->test(ServersIndex::class)
        ->set('name', 'Blocked Server')
        ->set('host', '192.168.1.20')
        ->set('port', 22)
        ->set('username', 'forge')
        ->call('createServer')
        ->assertForbidden();
});

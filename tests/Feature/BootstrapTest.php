<?php

use App\Models\Server;
use App\Models\ServerBootstrapToken;
use App\Models\SshKey;
use App\Models\User;
use App\Services\ServerBootstrapService;

it('serves a single-use bootstrap script and accepts the callback', function () {
    $user = User::factory()->create();
    $team = $user->currentTeam;
    $sshKey = SshKey::factory()->create([
        'team_id' => $team->id,
        'created_by' => $user->id,
    ]);

    $server = Server::create([
        'team_id' => $team->id,
        'ssh_key_id' => $sshKey->id,
        'created_by' => $user->id,
        'name' => 'Edge Node',
        'host' => '192.168.10.5',
        'port' => 22,
        'username' => 'forge',
        'provider' => 'manual',
        'desired_state' => ['os' => 'ubuntu'],
        'observed_state' => [],
    ]);

    $token = app(ServerBootstrapService::class)->issue($server, $user);

    $this->get(route('bootstrap.show', $token->token))
        ->assertOk()
        ->assertSeeText('Bootstrap complete.');

    expect($token->fresh()->used_at)->not->toBeNull();

    $this->get(route('bootstrap.show', $token->token))
        ->assertStatus(410);

    $this->post(route('bootstrap.callback', $token->token), [
        'status' => 'succeeded',
        'hostname' => 'forge-01',
        'os_version' => '24.04',
        'panel' => 'http://localhost',
    ])->assertNoContent();

    expect($server->fresh())
        ->status->toBe('ready')
        ->os_version->toBe('24.04');
});

it('rejects expired bootstrap tokens', function () {
    $user = User::factory()->create();
    $server = Server::factory()->create([
        'team_id' => $user->currentTeam->id,
        'created_by' => $user->id,
    ]);

    $token = ServerBootstrapToken::create([
        'server_id' => $server->id,
        'created_by' => $user->id,
        'token' => 'expired-token',
        'expires_at' => now()->subMinute(),
    ]);

    expect($token->isValid())->toBeFalse();

    $this->get(route('bootstrap.show', $token->token))
        ->assertStatus(410);
});

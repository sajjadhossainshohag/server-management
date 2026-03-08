<?php

use App\Models\Team;
use App\Models\TeamMember;
use App\Models\User;

it('recovers a missing current team for existing users', function () {
    $user = User::factory()->create();
    $team = $user->currentTeam;

    $user->forceFill(['current_team_id' => null])->save();

    expect($user->fresh()->currentTeam)->toBeNull();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk();

    expect($user->fresh()->current_team_id)->toBe($team->id);
});

it('creates a team for a user that has no memberships', function () {
    $user = User::factory()->create();
    $teamId = $user->current_team_id;

    TeamMember::where('user_id', $user->id)->delete();
    Team::where('id', $teamId)->delete();
    $user->forceFill(['current_team_id' => null])->save();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk();

    expect($user->fresh()->currentTeam)->not->toBeNull();
});

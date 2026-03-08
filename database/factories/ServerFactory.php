<?php

namespace Database\Factories;

use App\Models\Server;
use App\Models\SshKey;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServerFactory extends Factory
{
    protected $model = Server::class;

    public function definition(): array
    {
        $team = Team::factory()->create();
        $user = User::factory()->create();
        $sshKey = SshKey::factory()->create([
            'team_id' => $team->id,
            'created_by' => $user->id,
        ]);

        return [
            'team_id' => $team->id,
            'ssh_key_id' => $sshKey->id,
            'created_by' => $user->id,
            'name' => 'Primary Server',
            'host' => $this->faker->ipv4(),
            'port' => 22,
            'username' => 'forge',
            'status' => 'pending',
            'provider' => 'manual',
            'desired_state' => ['php' => '8.3'],
            'observed_state' => [],
        ];
    }
}

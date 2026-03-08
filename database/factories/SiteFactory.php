<?php

namespace Database\Factories;

use App\Models\Server;
use App\Models\Site;
use Illuminate\Database\Eloquent\Factories\Factory;

class SiteFactory extends Factory
{
    protected $model = Site::class;

    public function definition(): array
    {
        $server = Server::factory()->create();

        return [
            'team_id' => $server->team_id,
            'server_id' => $server->id,
            'created_by' => $server->created_by,
            'name' => 'marketing-app',
            'domain' => $this->faker->domainName(),
            'repository' => 'git@github.com:example/repo.git',
            'branch' => 'main',
            'deploy_path' => '/home/forge/marketing-app',
            'php_version' => '8.3',
            'deploy_script_enabled' => false,
            'run_migrations' => false,
            'install_node_dependencies' => false,
            'environment' => "APP_NAME=Forge\nAPP_ENV=production",
            'desired_state' => ['ssl' => 'letsencrypt'],
            'observed_state' => [],
        ];
    }
}

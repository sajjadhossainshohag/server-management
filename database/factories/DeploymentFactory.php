<?php

namespace Database\Factories;

use App\Models\Deployment;
use App\Models\Site;
use Illuminate\Database\Eloquent\Factories\Factory;

class DeploymentFactory extends Factory
{
    protected $model = Deployment::class;

    public function definition(): array
    {
        $site = Site::factory()->create();

        return [
            'site_id' => $site->id,
            'team_id' => $site->team_id,
            'triggered_by' => $site->created_by,
            'status' => 'pending',
            'migration_mode' => false,
            'rollback_performed' => false,
        ];
    }
}

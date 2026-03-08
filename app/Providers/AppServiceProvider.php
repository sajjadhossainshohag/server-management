<?php

namespace App\Providers;

use App\Contracts\RemoteCommandRunner;
use App\Services\ProcessRemoteCommandRunner;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(RemoteCommandRunner::class, ProcessRemoteCommandRunner::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        if (! Schema::hasTable(config('permission.table_names.roles'))
            || ! Schema::hasTable(config('permission.table_names.permissions'))) {
            return;
        }

        foreach (config('forge.team_roles', []) as $role => $permissions) {
            Role::findOrCreate($role, 'web');

            foreach ($permissions as $permission) {
                Permission::findOrCreate($permission, 'web');
            }
        }
    }
}

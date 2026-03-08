<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTeam;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Site extends Model
{
    use BelongsToTeam;
    use HasFactory;

    protected $fillable = [
        'team_id',
        'server_id',
        'created_by',
        'name',
        'domain',
        'repository',
        'branch',
        'deploy_path',
        'php_version',
        'deploy_script_enabled',
        'deploy_script',
        'run_migrations',
        'install_node_dependencies',
        'environment',
        'desired_state',
        'observed_state',
    ];

    protected $casts = [
        'deploy_script_enabled' => 'boolean',
        'run_migrations' => 'boolean',
        'install_node_dependencies' => 'boolean',
        'environment' => 'encrypted',
        'desired_state' => 'array',
        'observed_state' => 'array',
    ];

    protected static function booted(): void
    {
        static::creating(function (Site $site): void {
            $site->uuid ??= (string) Str::uuid();
        });
    }

    public function server(): BelongsTo
    {
        return $this->belongsTo(Server::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function deployments(): HasMany
    {
        return $this->hasMany(Deployment::class);
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}

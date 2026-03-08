<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTeam;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Server extends Model
{
    use BelongsToTeam;
    use HasFactory;

    protected $fillable = [
        'team_id',
        'ssh_key_id',
        'created_by',
        'name',
        'host',
        'port',
        'username',
        'status',
        'os_name',
        'os_version',
        'provider',
        'region',
        'desired_state',
        'observed_state',
        'last_seen_at',
        'bootstrapped_at',
    ];

    protected $casts = [
        'desired_state' => 'array',
        'observed_state' => 'array',
        'last_seen_at' => 'datetime',
        'bootstrapped_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Server $server): void {
            $server->uuid ??= (string) Str::uuid();
        });
    }

    public function sshKey(): BelongsTo
    {
        return $this->belongsTo(SshKey::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function bootstrapTokens(): HasMany
    {
        return $this->hasMany(ServerBootstrapToken::class);
    }

    public function provisioningRuns(): HasMany
    {
        return $this->hasMany(ServerProvisioningRun::class);
    }

    public function sites(): HasMany
    {
        return $this->hasMany(Site::class);
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}

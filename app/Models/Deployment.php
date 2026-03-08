<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTeam;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Deployment extends Model
{
    use HasFactory;
    use BelongsToTeam;

    protected $fillable = [
        'site_id',
        'team_id',
        'triggered_by',
        'status',
        'release_name',
        'commit_hash',
        'branch',
        'current_path',
        'previous_path',
        'migration_mode',
        'rollback_performed',
        'summary',
        'started_at',
        'finished_at',
    ];

    protected $casts = [
        'migration_mode' => 'boolean',
        'rollback_performed' => 'boolean',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Deployment $deployment): void {
            $deployment->uuid ??= (string) Str::uuid();
        });
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function triggeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'triggered_by');
    }

    public function steps(): HasMany
    {
        return $this->hasMany(DeploymentStep::class);
    }
}

<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    protected string $guard_name = 'web';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'current_team_id',
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'current_team_id' => 'integer',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (User $user): void {
            $team = $user->ownedTeams()->create([
                'name' => "{$user->name}'s Team",
            ]);

            $team->members()->attach($user->id, ['role' => 'owner']);
            $user->forceFill(['current_team_id' => $team->id])->saveQuietly();
        });
    }

    public function currentTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'current_team_id');
    }

    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'team_members')
            ->withPivot(['role'])
            ->withTimestamps();
    }

    public function ownedTeams(): HasMany
    {
        return $this->hasMany(Team::class, 'owner_id');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function availableTeams(): Collection
    {
        return $this->teams()->get();
    }

    public function roleForTeam(?Team $team = null): ?string
    {
        $team ??= $this->currentTeam;

        if (! $team) {
            return null;
        }

        return $this->teams()
            ->where('teams.id', $team->id)
            ->first()
            ?->pivot
            ?->role;
    }

    public function canTeam(string $permission, ?Team $team = null): bool
    {
        $role = $this->roleForTeam($team);

        if (! $role) {
            return false;
        }

        return in_array($permission, config("forge.team_roles.{$role}", []), true);
    }

    public function switchTeam(Team $team): void
    {
        abort_unless($this->teams()->whereKey($team->id)->exists(), 403);

        $this->forceFill(['current_team_id' => $team->id])->save();
    }

    public function resolveCurrentTeam(): ?Team
    {
        if ($this->current_team_id && $this->currentTeam) {
            return $this->currentTeam;
        }

        $team = $this->teams()->first() ?? $this->ownedTeams()->first();

        if (! $team) {
            $team = $this->ownedTeams()->create([
                'name' => "{$this->name}'s Team",
            ]);

            $team->members()->syncWithoutDetaching([
                $this->id => ['role' => 'owner'],
            ]);
        } elseif (! $this->teams()->whereKey($team->id)->exists()) {
            $team->members()->syncWithoutDetaching([
                $this->id => ['role' => $team->owner_id === $this->id ? 'owner' : 'viewer'],
            ]);
        }

        $this->forceFill(['current_team_id' => $team->id])->saveQuietly();
        $this->unsetRelation('currentTeam');
        $this->setRelation('currentTeam', $team);

        return $team;
    }
}

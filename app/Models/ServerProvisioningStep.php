<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServerProvisioningStep extends Model
{
    protected $fillable = [
        'server_provisioning_run_id',
        'name',
        'status',
        'output',
        'error_output',
        'started_at',
        'finished_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function run(): BelongsTo
    {
        return $this->belongsTo(ServerProvisioningRun::class, 'server_provisioning_run_id');
    }
}

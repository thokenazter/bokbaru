<?php

namespace App\Modules\BOK\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobExportLog extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'job_id',
        'type',
        'status',
        'progress',
        'started_at',
        'finished_at',
        'log',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'progress' => 'array',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'updated_by');
    }
}


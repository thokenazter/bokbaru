<?php

namespace App\Modules\BOK\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpjChecklistItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'spj_checklist_id',
        'code',
        'label',
        'is_required',
        'is_completed',
        'notes',
        'file_path',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'is_completed' => 'boolean',
    ];

    public function checklist(): BelongsTo
    {
        return $this->belongsTo(SpjChecklist::class, 'spj_checklist_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'updated_by');
    }
}


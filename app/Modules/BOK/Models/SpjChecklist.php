<?php

namespace App\Modules\BOK\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SpjChecklist extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'spj_type',
        'status',
        'completed_count',
        'items_required',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'completed_count' => 'integer',
        'items_required' => 'integer',
    ];

    public function subject(): MorphTo
    {
        return $this->morphTo('subject');
    }

    public function items(): HasMany
    {
        return $this->hasMany(SpjChecklistItem::class);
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


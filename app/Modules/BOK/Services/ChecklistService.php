<?php

namespace App\Modules\BOK\Services;

use App\Modules\BOK\Models\SpjChecklist;
use App\Modules\BOK\Models\SpjChecklistItem;
use App\Modules\BOK\Models\SpjVerificationLog;

class ChecklistService
{
    /** Generate checklist for a subject (LPJ/SPJ) with given template items (stub). */
    public function generate(object $subject, string $spjType, array $items): SpjChecklist
    {
        $checklist = new SpjChecklist([
            'spj_type' => $spjType,
            'status' => 'DRAFT',
        ]);
        $checklist->subject()->associate($subject);
        $checklist->save();

        foreach ($items as $row) {
            $checklist->items()->create([
                'code' => $row['code'] ?? null,
                'label' => $row['label'] ?? '',
                'is_required' => (bool)($row['is_required'] ?? true),
                'is_completed' => false,
            ]);
        }

        $checklist->items_required = $checklist->items()->count();
        $checklist->completed_count = 0;
        $checklist->save();

        return $checklist;
    }

    /** Transition SPJ state and record verification log (stub). */
    public function transition(object $subject, string $from, string $to, ?string $remarks = null): SpjVerificationLog
    {
        $log = new SpjVerificationLog([
            'from_state' => $from,
            'to_state' => $to,
            'remarks' => $remarks,
        ]);
        $log->subject()->associate($subject);
        $log->save();
        return $log;
    }
}


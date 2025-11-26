<?php

namespace App\Modules\BOK\Services;

use App\Modules\BOK\Models\LedgerEntry;

class LedgerPostingService
{
    /**
     * Post a debit/credit into ledger based on subject approval (LPJ/SPJ).
     */
    public function postFromApproval(object $subject, array $data): LedgerEntry
    {
        // Minimal stub: create a ledger entry; business rules to be implemented.
        $entry = new LedgerEntry();
        $entry->entry_date = $data['entry_date'] ?? now()->toDateString();
        $entry->account_type = $data['account_type'] ?? 'CASH';
        $entry->description = $data['description'] ?? ('Auto-post from '.class_basename($subject));
        $entry->reference = $data['reference'] ?? null;
        $entry->debit = (float) ($data['debit'] ?? 0);
        $entry->credit = (float) ($data['credit'] ?? 0);
        $entry->period_year = (int) ($data['period_year'] ?? now()->year);
        $entry->period_month = (int) ($data['period_month'] ?? now()->month);
        $entry->balance = (float) ($data['balance'] ?? 0);
        $entry->posted_at = now();
        $entry->source()->associate($subject);
        $entry->save();

        return $entry;
    }
}


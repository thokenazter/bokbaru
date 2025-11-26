<?php

namespace App\Modules\BOK\Services;

use App\Modules\BOK\Models\BankReconciliation;

class ReconciliationService
{
    /** Import and parse bank statement file; return parsed rows (stub). */
    public function importStatement(string $path): array
    {
        // TODO: parse CSV/XLSX
        return [];
    }

    /** Perform matching between ledger and statement rows (stub). */
    public function autoMatch(BankReconciliation $rec, array $statementRows): BankReconciliation
    {
        // TODO: implement matching rules
        $rec->matched_count = 0;
        $rec->unmatched_count = 0;
        $rec->status = 'DRAFT';
        $rec->save();
        return $rec;
    }
}


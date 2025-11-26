<?php

namespace App\Modules\BOK\Http\Controllers;

use App\Modules\BOK\Models\BankReconciliation;
use App\Modules\BOK\Models\LedgerEntry;
use Illuminate\Http\Request;

class BankReconciliationController
{
    public function index(Request $request)
    {
        $this->authorizeSuperAdmin($request);
        $list = BankReconciliation::orderByDesc('year')->orderByDesc('month')->paginate(15);
        return view('bok.reconciliations.index', compact('list'));
    }

    public function create(Request $request)
    {
        $this->authorizeSuperAdmin($request);
        return view('bok.reconciliations.create');
    }

    public function store(Request $request)
    {
        $this->authorizeSuperAdmin($request);
        $data = $request->validate([
            'year' => ['required','integer','min:2000','max:2100'],
            'month' => ['required','integer','min:1','max:12'],
            'file' => ['required','file'],
        ]);

        $year = (int) $data['year'];
        $month = (int) $data['month'];
        $path = $request->file('file')->getRealPath();

        // Parse CSV: expected columns: date(YYYY-MM-DD), description, amount (positive for deposit, negative for withdrawal)
        $rows = [];
        if (($h = fopen($path, 'r')) !== false) {
            $line = 0;
            while (($cols = fgetcsv($h, 0, ',')) !== false) {
                $line++;
                if ($line === 1 && count($cols) >= 1 && preg_match('/date/i', $cols[0])) {
                    // header row
                    continue;
                }
                $date = $cols[0] ?? '';
                $desc = $cols[1] ?? '';
                $amt = (float) str_replace(['.',','], ['','.' ], $cols[2] ?? 0);
                $rows[] = [
                    'date' => $date,
                    'description' => $desc,
                    'amount' => $amt,
                ];
            }
            fclose($h);
        }

        // Auto-match: find ledger entries on same date with debit==amount (if amount>0) or credit==abs(amount) (if amount<0) for BANK account in same period
        $matches = 0; $unmatched = 0;
        $detail = [];
        foreach ($rows as $r) {
            $date = $r['date'];
            $amt = (float) $r['amount'];
            $q = LedgerEntry::query()
                ->where('period_year', $year)
                ->where('period_month', $month)
                ->where('account_type', 'BANK')
                ->whereDate('entry_date', $date);
            if ($amt >= 0) {
                $q->whereRaw('ABS(debit - ?) < 0.005', [$amt]);
            } else {
                $q->whereRaw('ABS(credit - ?) < 0.005', [abs($amt)]);
            }
            $hit = $q->first();
            if ($hit) {
                $matches++;
                $detail[] = ['row' => $r, 'matched' => true, 'ledger_id' => $hit->id, 'ledger_ref' => $hit->reference, 'ledger_desc' => $hit->description];
            } else {
                $unmatched++;
                $detail[] = ['row' => $r, 'matched' => false];
            }
        }

        $rec = BankReconciliation::updateOrCreate(
            ['year' => $year, 'month' => $month],
            [
                'statement_ending_balance' => 0,
                'ledger_ending_balance' => (float) (LedgerEntry::query()
                    ->where('period_year', $year)
                    ->where('period_month', $month)
                    ->orderByDesc('entry_date')->orderByDesc('id')->value('balance') ?? 0),
                'matched_count' => $matches,
                'unmatched_count' => $unmatched,
                'status' => $unmatched === 0 ? 'RECONCILED' : ($matches > 0 ? 'PARTIAL' : 'DRAFT'),
                'data' => ['rows' => $detail],
                'created_by' => $request->user()->id,
            ]
        );

        return redirect()->route('bok.recon.show', $rec)->with('success', 'Rekonsiliasi dibuat.');
    }

    public function show(Request $request, BankReconciliation $reconciliation)
    {
        $this->authorizeSuperAdmin($request);
        return view('bok.reconciliations.show', ['rec' => $reconciliation]);
    }

    private function authorizeSuperAdmin(Request $request): void
    {
        $user = $request->user();
        if (!$user || !$user->isSuperAdmin()) abort(403);
    }
}


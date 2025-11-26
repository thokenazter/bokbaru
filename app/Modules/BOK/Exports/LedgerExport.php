<?php

namespace App\Modules\BOK\Exports;

use App\Modules\BOK\Models\LedgerEntry;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithColumnWidths;

class LedgerExport implements FromView, WithColumnWidths
{
    public function __construct(private int $year, private ?int $month = null)
    {
    }

    public function view(): View
    {
        $query = LedgerEntry::query()
            ->where('period_year', $this->year)
            ->orderBy('entry_date')
            ->orderBy('id');
        if (!empty($this->month)) {
            $query->where('period_month', (int) $this->month);
        }
        $entries = $query->get();

        $summary = [
            'debit' => (clone $query)->sum('debit'),
            'credit' => (clone $query)->sum('credit'),
        ];

        return view('exports.ledger', [
            'year' => $this->year,
            'month' => $this->month,
            'entries' => $entries,
            'summary' => $summary,
        ]);
    }

    public function columnWidths(): array
    {
        return [
            'A' => 12, // Tanggal
            'B' => 12, // Akun
            'C' => 40, // Uraian
            'D' => 20, // Referensi
            'E' => 16, // Debit
            'F' => 16, // Kredit
            'G' => 16, // Saldo
        ];
    }
}


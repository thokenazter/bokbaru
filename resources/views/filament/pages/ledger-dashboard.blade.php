@php
    use App\Modules\BOK\Models\LedgerEntry;
    $year = (int) request('year', (int) date('Y'));
    $month = request()->filled('month') ? (int) request('month') : null;
    $q = LedgerEntry::query()->where('period_year', $year);
    if (!empty($month)) $q->where('period_month', $month);
    $entries = $q->orderBy('entry_date')->orderBy('id')->limit(500)->get();
    $sumDebit = $entries->sum('debit');
    $sumCredit = $entries->sum('credit');
@endphp

<x-filament::page>
    <div class="space-y-4">
        <form method="GET" class="flex items-end gap-4">
            <div>
                <label class="block text-sm font-medium">Tahun</label>
                <input type="number" name="year" value="{{ $year }}" class="fi-input w-28" min="2000" max="2100" />
            </div>
            <div>
                <label class="block text-sm font-medium">Bulan (opsional)</label>
                <input type="number" name="month" value="{{ $month }}" class="fi-input w-24" min="1" max="12" />
            </div>
            <button class="fi-btn fi-btn-primary">Terapkan</button>

            <a class="fi-btn fi-btn-secondary" href="{{ route('bok.ledger.export', ['year' => $year, 'month' => $month]) }}">Export Excel</a>
            <a class="fi-btn" href="{{ route('bok.ledger.export-pdf', ['year' => $year, 'month' => $month]) }}">Export PDF</a>
        </form>

        <form method="POST" action="{{ route('bok.ledger.opening.store') }}" class="flex items-end gap-4">
            @csrf
            <div>
                <label class="block text-sm font-medium">Tahun</label>
                <input type="number" name="year" value="{{ $year }}" class="fi-input w-28" min="2000" max="2100" />
            </div>
            <div>
                <label class="block text-sm font-medium">Bulan</label>
                <input type="number" name="month" value="{{ $month ?? '' }}" class="fi-input w-24" min="1" max="12" required />
            </div>
            <div>
                <label class="block text-sm font-medium">Akun</label>
                <select name="account_type" class="fi-input w-28">
                    <option value="BANK">BANK</option>
                    <option value="CASH" @if(old('account_type')==='CASH') selected @endif>CASH</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium">Saldo Awal</label>
                <input type="number" step="0.01" name="amount" class="fi-input w-40" placeholder="0.00" required />
            </div>
            <button class="fi-btn fi-btn-primary">Simpan Saldo Awal</button>
        </form>

        <div class="text-sm text-gray-600">
            <div>Periode: {{ $year }}{{ $month ? ('-' . str_pad($month, 2, '0', STR_PAD_LEFT)) : '' }}</div>
            <div>Jumlah transaksi: {{ $entries->count() }}</div>
            <div>Total Debit: Rp {{ number_format($sumDebit, 2, ',', '.') }} | Total Kredit: Rp {{ number_format($sumCredit, 2, ',', '.') }}</div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="p-2 text-left">Tanggal</th>
                        <th class="p-2 text-left">Akun</th>
                        <th class="p-2 text-left">Uraian</th>
                        <th class="p-2 text-left">Referensi</th>
                        <th class="p-2 text-right">Debit</th>
                        <th class="p-2 text-right">Kredit</th>
                        <th class="p-2 text-right">Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($entries as $e)
                        <tr class="border-b">
                            <td class="p-2">{{ optional($e->entry_date)->format('d/m/Y') }}</td>
                            <td class="p-2">{{ $e->account_type }}</td>
                            <td class="p-2">{{ $e->description }}</td>
                            <td class="p-2">{{ $e->reference }}</td>
                            <td class="p-2 text-right">{{ number_format($e->debit, 2, ',', '.') }}</td>
                            <td class="p-2 text-right">{{ number_format($e->credit, 2, ',', '.') }}</td>
                            <td class="p-2 text-right">{{ number_format($e->balance, 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <form method="POST" action="{{ route('bok.ledger.period.toggle') }}" onsubmit="return confirm('Ubah status lock periode?')">
            @csrf
            <input type="hidden" name="year" value="{{ $year }}" />
            <input type="hidden" name="month" value="{{ $month ?? '' }}" />
            <button class="fi-btn">Lock/Unlock Periode</button>
        </form>
    </div>
</x-filament::page>

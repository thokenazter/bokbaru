<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <div class="bg-gradient-to-r from-indigo-600 to-purple-700 rounded-2xl shadow-xl p-6 text-white flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold">Rekonsiliasi Bank</h1>
                        <p class="text-indigo-100">Cocokkan transaksi ledger BANK dengan mutasi bank</p>
                    </div>
                    <a href="{{ route('bok.recon.create') }}" class="bg-white text-indigo-700 px-4 py-2 rounded-lg font-medium hover:bg-indigo-50">Buat Rekonsiliasi</a>
                </div>
            </div>

            @if (session('success'))
                <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl">{{ session('success') }}</div>
            @endif

            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Periode</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Matched</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Unmatched</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($list as $r)
                        <tr>
                            <td class="px-6 py-3 text-sm text-gray-900">{{ sprintf('%04d-%02d', $r->year, $r->month) }}</td>
                            <td class="px-6 py-3 text-sm text-gray-900">{{ $r->matched_count }}</td>
                            <td class="px-6 py-3 text-sm text-gray-900">{{ $r->unmatched_count }}</td>
                            <td class="px-6 py-3 text-sm">
                                <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium {{ $r->status==='RECONCILED' ? 'bg-emerald-100 text-emerald-700' : ($r->status==='PARTIAL' ? 'bg-amber-100 text-amber-700' : 'bg-gray-100 text-gray-700') }}">{{ $r->status }}</span>
                            </td>
                            <td class="px-6 py-3 text-sm text-gray-900">
                                <a href="{{ route('bok.recon.show', $r) }}" class="px-3 py-1 bg-indigo-600 hover:bg-indigo-700 text-white rounded">Detail</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-6 text-center text-gray-500">Belum ada rekonsiliasi</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4">{{ $list->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>


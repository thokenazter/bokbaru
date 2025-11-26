<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <div class="bg-gradient-to-r from-indigo-600 to-purple-700 rounded-2xl shadow-xl p-6 text-white flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold">Template Manager</h1>
                        <p class="text-indigo-100">Kelola template dokumen (Word/Excel)</p>
                    </div>
                    <a href="{{ route('bok.templates.create') }}" class="bg-white text-indigo-700 px-4 py-2 rounded-lg font-medium hover:bg-indigo-50">Unggah Template</a>
                </div>
            </div>

            @if (session('success'))
                <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">{{ session('error') }}</div>
            @endif

            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-4 mb-4">
                <form method="GET" class="flex items-end gap-3">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tipe</label>
                        <select name="type" class="rounded-xl border-gray-300">
                            <option value="">Semua</option>
                            @foreach ($types as $t)
                                <option value="{{ $t }}" {{ ($type ?? '') === $t ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Filter</button>
                </form>
            </div>

            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Tipe</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Versi</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Aktif</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($templates as $tpl)
                        <tr>
                            <td class="px-6 py-3 text-sm text-gray-900">{{ $tpl->name }}</td>
                            <td class="px-6 py-3 text-sm text-gray-900">{{ $tpl->type }}</td>
                            <td class="px-6 py-3 text-sm text-gray-900">{{ $tpl->version }}</td>
                            <td class="px-6 py-3 text-sm">
                                @if($tpl->is_active)
                                    <span class="inline-flex items-center px-2 py-1 rounded bg-emerald-100 text-emerald-700 text-xs font-medium">
                                        <i class="fas fa-check mr-1"></i>Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-1 rounded bg-gray-100 text-gray-700 text-xs font-medium">Tidak</span>
                                @endif
                            </td>
                            <td class="px-6 py-3 text-sm text-gray-900">
                                <div class="flex items-center gap-2">
                                    <form method="POST" action="{{ route('bok.templates.activate', $tpl) }}">
                                        @csrf
                                        <button class="px-3 py-1 bg-indigo-600 hover:bg-indigo-700 text-white rounded">Aktifkan</button>
                                    </form>
                                    <a href="{{ route('bok.templates.download', $tpl) }}" class="px-3 py-1 bg-sky-600 hover:bg-sky-700 text-white rounded">Unduh</a>
                                    <form method="POST" action="{{ route('bok.templates.destroy', $tpl) }}" onsubmit="return confirm('Hapus template ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="px-3 py-1 bg-rose-600 hover:bg-rose-700 text-white rounded">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-6 text-center text-gray-500">Belum ada template</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4">{{ $templates->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>


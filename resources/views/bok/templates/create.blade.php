<x-app-layout>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <div class="bg-gradient-to-r from-indigo-600 to-purple-700 rounded-2xl shadow-xl p-6 text-white">
                    <h1 class="text-2xl font-bold">Unggah Template</h1>
                    <p class="text-indigo-100">Tambah template Word/Excel baru</p>
                </div>
            </div>

            @if ($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <form method="POST" action="{{ route('bok.templates.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="mt-1 block w-full rounded-xl border-gray-300" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tipe</label>
                        <select name="type" class="mt-1 block w-full rounded-xl border-gray-300" required>
                            @foreach (['LPJ','TB','SPPT','RAB','OTHER'] as $t)
                                <option value="{{ $t }}" {{ old('type')===$t ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Versi</label>
                        <input type="number" name="version" min="1" value="{{ old('version', 1) }}" class="mt-1 block w-32 rounded-xl border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">File (.docx / .xlsx)</label>
                        <input type="file" name="file" class="mt-1 block w-full" required>
                    </div>
                    <div class="flex items-center">
                        <label class="inline-flex items-center text-sm text-gray-700">
                            <input type="checkbox" name="activate" value="1" class="mr-2 rounded">
                            Aktifkan setelah unggah
                        </label>
                    </div>
                    <div class="pt-2">
                        <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Simpan</button>
                        <a href="{{ route('bok.templates.index') }}" class="ml-2 text-gray-600 hover:text-gray-800">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>


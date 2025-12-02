<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Kriteria</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('kriteria.update', $kriteria) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Kode Kriteria</label>
                        <input type="text" name="kode_kriteria"
                            value="{{ old('kode_kriteria', $kriteria->kode_kriteria) }}" required
                            placeholder="Contoh: C6"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('kode_kriteria') border-red-500 @enderror">
                        @error('kode_kriteria')
                            <p class="text-red-500 text-xs italic">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nama Kriteria</label>
                        <input type="text" name="nama_kriteria"
                            value="{{ old('nama_kriteria', $kriteria->nama_kriteria) }}" required
                            placeholder="Contoh: Prestasi Akademik"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('nama_kriteria') border-red-500 @enderror">
                        @error('nama_kriteria')
                            <p class="text-red-500 text-xs italic">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Sifat Kriteria</label>
                        <select name="sifat" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('sifat') border-red-500 @enderror">
                            <option value="">-- Pilih Sifat --</option>
                            <option value="Benefit" {{ old('sifat', $kriteria->sifat) == 'Benefit' ? 'selected' : '' }}>
                                Benefit (Semakin
                                tinggi semakin baik)</option>
                            <option value="Cost" {{ old('sifat', $kriteria->sifat) == 'Cost' ? 'selected' : '' }}>Cost
                                (Semakin rendah semakin baik)</option>
                        </select>
                        @error('sifat')
                            <p class="text-red-500 text-xs italic">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Keterangan (Opsional)</label>
                        <textarea name="keterangan" rows="3"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                            placeholder="Penjelasan singkat tentang kriteria ini">{{ old('keterangan', $kriteria->keterangan) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Urutan</label>
                        <input type="number" name="urutan" value="{{ old('urutan', $kriteria->urutan) }}" required
                            min="1"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('urutan') border-red-500 @enderror">
                        @error('urutan')
                            <p class="text-red-500 text-xs italic">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                            class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Update</button>
                        <a href="{{ route('kriteria.index') }}"
                            class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Sub-Kriteria: {{ $kriteria->nama_kriteria }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('sub-kriteria.update', [$kriteria, $subKriteria]) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4 bg-blue-50 p-4 rounded">
                        <p class="text-sm text-blue-800">
                            <strong>Kriteria:</strong> {{ $kriteria->kode_kriteria }} - {{ $kriteria->nama_kriteria }}
                            <br>
                            <strong>Sifat:</strong> {{ $kriteria->sifat }}
                        </p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nama Sub-Kriteria</label>
                        <input type="text" name="nama_sub" value="{{ old('nama_sub', $subKriteria->nama_sub) }}"
                            required placeholder="Contoh: Pendapatan < Rp 2.000.000"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('nama_sub') border-red-500 @enderror">
                        @error('nama_sub')
                            <p class="text-red-500 text-xs italic">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Nilai Minimum</label>
                            <input type="number" step="0.01" name="nilai_min"
                                value="{{ old('nilai_min', $subKriteria->nilai_min) }}" required
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('nilai_min') border-red-500 @enderror">
                            @error('nilai_min')
                                <p class="text-red-500 text-xs italic">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Nilai Maksimum</label>
                            <input type="number" step="0.01" name="nilai_max"
                                value="{{ old('nilai_max', $subKriteria->nilai_max) }}" required
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('nilai_max') border-red-500 @enderror">
                            @error('nilai_max')
                                <p class="text-red-500 text-xs italic">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Bobot Sub-Kriteria</label>
                        <input type="number" name="bobot_sub" value="{{ old('bobot_sub', $subKriteria->bobot_sub) }}"
                            required min="1" max="5"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('bobot_sub') border-red-500 @enderror">
                        @error('bobot_sub')
                            <p class="text-red-500 text-xs italic">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Keterangan (Opsional)</label>
                        <textarea name="keterangan" rows="2"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                            placeholder="Deskripsi tambahan">{{ old('keterangan', $subKriteria->keterangan) }}</textarea>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                            class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Update</button>
                        <a href="{{ route('sub-kriteria.index', $kriteria) }}"
                            class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

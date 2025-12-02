<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Sub-Kriteria: {{ $kriteria->nama_kriteria }}
                </h2>
                <p class="text-sm text-gray-600">{{ $kriteria->kode_kriteria }} - {{ $kriteria->sifat }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('kriteria.index') }}"
                    class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                    ← Kembali
                </a>
                <a href="{{ route('sub-kriteria.create', $kriteria) }}"
                    class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                    + Tambah Sub-Kriteria
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama
                                    Sub-Kriteria</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nilai Min
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nilai Max
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bobot</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($subKriteria as $index => $sk)
                                <tr>
                                    <td class="px-6 py-4">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4 font-medium">{{ $sk->nama_sub }}</td>
                                    <td class="px-6 py-4">{{ number_format($sk->nilai_min, 2) }}</td>
                                    <td class="px-6 py-4">{{ number_format($sk->nilai_max, 2) }}</td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-2 py-1 bg-blue-100 text-blue-800 rounded">{{ $sk->bobot_sub }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex gap-2">
                                            <a href="{{ route('sub-kriteria.edit', [$kriteria, $sk]) }}"
                                                class="px-3 py-1 bg-yellow-500 text-white text-sm rounded hover:bg-yellow-600">
                                                Edit
                                            </a>

                                            <form action="{{ route('sub-kriteria.destroy', [$kriteria, $sk]) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus sub-kriteria ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="px-3 py-1 bg-red-500 text-white text-sm rounded hover:bg-red-600">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                        Belum ada sub-kriteria. Silakan tambah sub-kriteria baru.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <h3 class="font-bold text-yellow-800 mb-2">💡 Tips:</h3>
                <ul class="text-sm text-yellow-700 space-y-1">
                    <li>Sub-kriteria digunakan untuk membagi nilai kriteria menjadi beberapa kategori</li>
                    <li>Contoh untuk "Pendapatan Orang Tua": &lt; 2 juta (bobot 5), 2-5 juta (bobot 3), &gt; 5 juta
                        (bobot 1)</li>
                    <li>Bobot sub-kriteria digunakan dalam perhitungan SAW</li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Kriteria</h2>
            <a href="{{ route('kriteria.create') }}" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                + Tambah Kriteria
            </a>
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
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama
                                    Kriteria</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sifat</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sub-Kriteria
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Urutan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($kriteria as $k)
                                <tr>
                                    <td class="px-6 py-4 font-medium">{{ $k->kode_kriteria }}</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium">{{ $k->nama_kriteria }}</div>
                                        <div class="text-sm text-gray-500">{{ $k->keterangan }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($k->sifat == 'Benefit')
                                            <span
                                                class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Benefit</span>
                                        @else
                                            <span
                                                class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">Cost</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('sub-kriteria.index', $k) }}"
                                            class="text-blue-600 hover:underline">
                                            {{ $k->subKriteria->count() }} sub-kriteria
                                        </a>
                                    </td>
                                    <td class="px-6 py-4">{{ $k->urutan }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex gap-2">
                                            <a href="{{ route('sub-kriteria.index', $k) }}"
                                                class="px-3 py-1 bg-purple-500 text-white text-sm rounded hover:bg-purple-600">
                                                Sub-Kriteria
                                            </a>

                                            <a href="{{ route('kriteria.edit', $k) }}"
                                                class="px-3 py-1 bg-yellow-500 text-white text-sm rounded hover:bg-yellow-600">
                                                Edit
                                            </a>

                                            <form action="{{ route('kriteria.destroy', $k) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus kriteria ini? Semua sub-kriteria juga akan terhapus.')">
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
                                        Belum ada kriteria. Silakan tambah kriteria baru.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h3 class="font-bold text-blue-800 mb-2">📘 Keterangan Sifat Kriteria:</h3>
                <ul class="text-sm text-blue-700 space-y-1">
                    <li><strong>Benefit:</strong> Semakin tinggi nilai, semakin baik (contoh: IPK, Jumlah Tanggungan)
                    </li>
                    <li><strong>Cost:</strong> Semakin rendah nilai, semakin baik (contoh: Pendapatan, UKT, Beasiswa)
                    </li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>

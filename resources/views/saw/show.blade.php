<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Hasil Perhitungan SAW - {{ $periode->nama_periode }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">{{ session('error') }}
                </div>
            @endif

            {{-- Informasi Bobot --}}
            @if ($bobot->isNotEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-semibold mb-4">Bobot Kriteria (dari AHP)</h3>
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                        @foreach ($bobot as $b)
                            <div class="p-3 bg-gray-50 rounded">
                                <p class="text-sm text-gray-600">{{ $b->kriteria->kode_kriteria }}</p>
                                <p class="font-semibold">{{ number_format($b->bobot, 4) }}</p>
                                <p class="text-xs text-gray-500">{{ $b->kriteria->sifat }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Tombol Hitung SAW --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <form action="{{ route('saw.calculate', $periode) }}" method="POST"
                    onsubmit="return confirm('Yakin ingin menghitung ulang SAW? Data sebelumnya akan diganti.')">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
                        🧮 Hitung / Hitung Ulang SAW
                    </button>
                    <a href="{{ route('saw.index') }}"
                        class="ml-2 px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Kembali</a>
                </form>
            </div>

            {{-- Hasil Peringkat --}}
            @if ($hasil->isNotEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4">Peringkat Mahasiswa</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Peringkat</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIM</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama
                                        Mahasiswa</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prodi
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nilai
                                        Preferensi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($hasil as $h)
                                    <tr class="{{ $h->peringkat <= 5 ? 'bg-green-50' : '' }}">
                                        <td class="px-6 py-4 whitespace-nowrap font-bold">
                                            @if ($h->peringkat == 1)
                                                🥇
                                            @elseif($h->peringkat == 2)
                                                🥈
                                            @elseif($h->peringkat == 3)
                                                🥉
                                            @endif
                                            {{ $h->peringkat }}
                                        </td>
                                        <td class="px-6 py-4">{{ $h->mahasiswa->nim }}</td>
                                        <td class="px-6 py-4">{{ $h->mahasiswa->nama }}</td>
                                        <td class="px-6 py-4">{{ $h->mahasiswa->prodi }}</td>
                                        <td class="px-6 py-4 font-semibold">
                                            {{ number_format($h->nilai_preferensi, 6) }}</td>
                                        <td class="px-6 py-4">
                                            <a href="{{ route('saw.detail', [$periode, $h->mahasiswa]) }}"
                                                class="text-blue-600 hover:text-blue-900">Detail</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
                    <p class="text-yellow-700">Belum ada hasil SAW. Klik tombol "Hitung SAW" di atas.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Perhitungan SAW - {{ $mahasiswa->nama }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Informasi Mahasiswa --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Informasi Mahasiswa</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div><span class="font-semibold">NIM:</span> {{ $mahasiswa->nim }}</div>
                    <div><span class="font-semibold">Nama:</span> {{ $mahasiswa->nama }}</div>
                    <div><span class="font-semibold">Prodi:</span> {{ $mahasiswa->prodi }}</div>
                    <div><span class="font-semibold">Peringkat:</span> <span
                            class="text-2xl font-bold text-green-600">{{ $hasil->peringkat }}</span></div>
                </div>
            </div>

            {{-- Detail Penilaian --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Detail Penilaian Per Kriteria</h3>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kriteria</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nilai Asli</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Skor</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bobot AHP</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($penilaian as $p)
                            <tr>
                                <td class="px-6 py-4">
                                    <strong>{{ $p->kriteria->kode_kriteria }}</strong> -
                                    {{ $p->kriteria->nama_kriteria }}
                                    <br><span class="text-xs text-gray-500">({{ $p->kriteria->sifat }})</span>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($p->kriteria->kode_kriteria == 'C1' || $p->kriteria->kode_kriteria == 'C4' || $p->kriteria->kode_kriteria == 'C5')
                                        Rp {{ number_format($p->nilai, 0, ',', '.') }}
                                    @else
                                        {{ $p->nilai }}
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-semibold">{{ $p->bobot_sub }}</td>
                                <td class="px-6 py-4">{{ number_format($bobot[$p->kriteria_id]->bobot ?? 0, 4) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Hasil Akhir --}}
            <div class="bg-green-50 border-l-4 border-green-400 p-6">
                <h3 class="text-lg font-semibold mb-2">Nilai Preferensi Akhir (SAW)</h3>
                <p class="text-3xl font-bold text-green-600">{{ number_format($hasil->nilai_preferensi, 6) }}</p>
                <p class="text-sm text-gray-600 mt-2">Peringkat: <strong>{{ $hasil->peringkat }}</strong> dari
                    {{ \App\Models\HasilSaw::where('periode_id', $periode->id)->count() }} mahasiswa</p>
            </div>

            <div class="mt-4">
                <a href="{{ route('saw.show', $periode) }}"
                    class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Kembali</a>
            </div>
        </div>
    </div>
</x-app-layout>

<!-- filepath: d:\SPPK\sipaku\resources\views\saw\index.blade.php -->
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Perhitungan SAW (Simple Additive Weighting)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Alert Messages --}}
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Info Periode Aktif --}}
            @if ($periode_aktif)
                <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-blue-700">
                                <strong>Periode Aktif:</strong> {{ $periode_aktif->nama_periode }}
                                <span class="text-xs">({{ $periode_aktif->tahun_ajaran }})</span>
                            </p>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700">
                                Tidak ada periode aktif. Silakan aktifkan periode terlebih dahulu di menu Periode.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Daftar Periode --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">📊 Pilih Periode untuk Perhitungan SAW</h3>

                    @if ($periode_list->isEmpty())
                        <div class="text-center py-8 text-gray-500">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <p class="mt-2">Belum ada periode tersedia</p>
                            <a href="{{ route('periode.index') }}"
                                class="mt-4 inline-block px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                                Buat Periode Baru
                            </a>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Periode</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Tahun Ajaran</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Status AHP</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Mahasiswa Dinilai</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Status SAW</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($periode_list as $p)
                                        @php
                                            $has_ahp = \App\Models\BobotKriteria::where('periode_id', $p->id)->exists();
                                            $count_penilaian = \App\Models\Penilaian::where('periode_id', $p->id)
                                                ->distinct('mahasiswa_id')
                                                ->count('mahasiswa_id');
                                            $has_saw = \App\Models\HasilSaw::where('periode_id', $p->id)->exists();
                                        @endphp
                                        <tr class="{{ $p->is_active ? 'bg-blue-50' : '' }}">
                                            <td class="px-6 py-4">
                                                <div class="font-medium">{{ $p->nama_periode }}</div>
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-600">
                                                {{ $p->tahun_ajaran }}
                                            </td>
                                            <td class="px-6 py-4">
                                                @if ($p->is_active)
                                                    <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">
                                                        ✓ Aktif
                                                    </span>
                                                @else
                                                    <span class="px-2 py-1 text-xs rounded bg-gray-100 text-gray-600">
                                                        Non-Aktif
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4">
                                                @if ($has_ahp)
                                                    <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">
                                                        ✓ Sudah
                                                    </span>
                                                @else
                                                    <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-800">
                                                        ✗ Belum
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <span
                                                    class="px-2 py-1 text-xs rounded {{ $count_penilaian > 0 ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-600' }}">
                                                    {{ $count_penilaian }} mahasiswa
                                                </span>
                                            </td>
                                            <td class="px-6 py-4">
                                                @if ($has_saw)
                                                    <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">
                                                        ✓ Sudah Dihitung
                                                    </span>
                                                @else
                                                    <span class="px-2 py-1 text-xs rounded bg-gray-100 text-gray-600">
                                                        Belum Dihitung
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex gap-2">
                                                    @if ($has_ahp && $count_penilaian > 0)
                                                        <form action="{{ route('saw.calculate', $p) }}" method="POST"
                                                            onsubmit="return confirm('Hitung ulang SAW untuk periode ini?')">
                                                            @csrf
                                                            <button type="submit"
                                                                class="px-3 py-1 bg-blue-500 text-white text-sm rounded hover:bg-blue-600">
                                                                🧮 {{ $has_saw ? 'Hitung Ulang' : 'Hitung SAW' }}
                                                            </button>
                                                        </form>
                                                    @endif

                                                    @if ($has_saw)
                                                        <a href="{{ route('saw.show', $p) }}"
                                                            class="px-3 py-1 bg-green-500 text-white text-sm rounded hover:bg-green-600">
                                                            📊 Lihat Hasil
                                                        </a>
                                                    @endif

                                                    @if (!$has_ahp)
                                                        <span class="text-xs text-gray-500 italic">Hitung AHP
                                                            dulu</span>
                                                    @elseif($count_penilaian == 0)
                                                        <span class="text-xs text-gray-500 italic">Belum ada
                                                            penilaian</span>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Informasi Perhitungan SAW --}}
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">ℹ️ Tentang Perhitungan SAW</h3>
                    <div class="prose text-sm text-gray-600">
                        <p class="mb-2"><strong>Simple Additive Weighting (SAW)</strong> adalah metode penjumlahan
                            terbobot untuk menentukan peringkat alternatif.</p>

                        <div class="bg-gray-50 p-4 rounded mt-4">
                            <p class="font-semibold mb-2">📋 Langkah Perhitungan:</p>
                            <ol class="list-decimal list-inside space-y-1">
                                <li>Normalisasi matriks keputusan (berdasarkan sifat kriteria Benefit/Cost)</li>
                                <li>Kalikan nilai normalisasi dengan bobot kriteria (dari AHP)</li>
                                <li>Jumlahkan hasil perkalian untuk setiap alternatif</li>
                                <li>Urutkan berdasarkan nilai preferensi tertinggi</li>
                            </ol>
                        </div>

                        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mt-4">
                            <p class="font-semibold text-yellow-800">⚠️ Syarat Perhitungan:</p>
                            <ul class="list-disc list-inside mt-2 text-yellow-700">
                                <li>Bobot kriteria (AHP) sudah dihitung</li>
                                <li>Sudah ada penilaian mahasiswa untuk periode tersebut</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

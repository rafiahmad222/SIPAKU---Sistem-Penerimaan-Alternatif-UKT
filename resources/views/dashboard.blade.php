<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                    Dashboard SPK Alternatif UKT
                </h2>
                <p class="text-sm text-gray-600 mt-1">Sistem Penentuan Penerima Alternatif UKT Mahasiswa</p>
            </div>
            <div class="text-sm text-gray-500">
                <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                {{ now()->format('d M Y') }}
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Welcome Banner --}}
            <div class="mb-8 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl shadow-lg overflow-hidden">
                <div class="p-8 text-white">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <h3 class="text-3xl font-bold mb-2">Selamat Datang, {{ Auth::user()->name }}! 👋</h3>
                            <p class="text-blue-100 text-lg mb-4">
                                @if ($periode_aktif)
                                    Periode Aktif: <span class="font-semibold">{{ $periode_aktif->nama_periode }}</span>
                                    •
                                    {{ $periode_aktif->tahun_ajaran }}
                                @else
                                    Belum ada periode aktif. Silakan aktifkan periode terlebih dahulu.
                                @endif
                            </p>
                            <div class="flex gap-3">
                                <a href="{{ route('periode.index') }}"
                                    class="px-5 py-2 bg-white text-blue-600 rounded-lg font-semibold hover:bg-blue-50 transition duration-150 inline-flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    Kelola Periode
                                </a>
                                <a href="{{ route('penerima.index') }}"
                                    class="px-5 py-2 bg-blue-500 text-white rounded-lg font-semibold hover:bg-blue-400 transition duration-150 inline-flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    Lihat Penerima
                                </a>
                            </div>
                        </div>
                        <div class="hidden lg:block">
                            <svg class="w-48 h-48 opacity-20" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Statistik Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-blue-100 text-blue-500">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-500">Total Mahasiswa</p>
                                <p class="text-2xl font-semibold text-gray-700">{{ $total_mahasiswa }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-green-100 text-green-500">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-500">Penerima Periode Aktif</p>
                                <p class="text-2xl font-semibold text-gray-700">{{ $total_penerima }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-yellow-100 text-yellow-500">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-500">Total Kriteria</p>
                                <p class="text-2xl font-semibold text-gray-700">{{ $total_kriteria }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-purple-100 text-purple-500">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-500">Total Periode</p>
                                <p class="text-2xl font-semibold text-gray-700">{{ $total_periode }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Status Perhitungan --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4">Status Perhitungan</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span>Perhitungan AHP (Bobot Kriteria)</span>
                            @if ($status_ahp)
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">Selesai</span>
                            @else
                                <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm">Belum</span>
                            @endif
                        </div>
                        <div class="flex items-center justify-between">
                            <span>Perhitungan SAW (Peringkat)</span>
                            @if ($status_saw)
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">Selesai</span>
                            @else
                                <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm">Belum</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
                    <div class="space-y-2">
                        <a href="{{ route('mahasiswa.create') }}"
                            class="block w-full px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 text-center">
                            + Tambah Mahasiswa
                        </a>
                        <a href="{{ route('penilaian.index') }}"
                            class="block w-full px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 text-center">
                            Input Penilaian
                        </a>
                        <a href="{{ route('ahp.index') }}"
                            class="block w-full px-4 py-2 bg-purple-500 text-white rounded hover:bg-purple-600 text-center">
                            Perhitungan AHP
                        </a>
                    </div>
                </div>
            </div>

            {{-- Top 5 Mahasiswa --}}
            @if ($top_mahasiswa->isNotEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4">Top 5 Mahasiswa (Periode Aktif)</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Peringkat</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIM
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prodi
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nilai
                                        Preferensi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($top_mahasiswa as $hasil)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if ($hasil->peringkat == 1)
                                                <span class="text-yellow-500 font-bold">🥇
                                                    {{ $hasil->peringkat }}</span>
                                            @elseif($hasil->peringkat == 2)
                                                <span class="text-gray-400 font-bold">🥈
                                                    {{ $hasil->peringkat }}</span>
                                            @elseif($hasil->peringkat == 3)
                                                <span class="text-orange-500 font-bold">🥉
                                                    {{ $hasil->peringkat }}</span>
                                            @else
                                                {{ $hasil->peringkat }}
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $hasil->mahasiswa->nim }}</td>
                                        <td class="px-6 py-4">{{ $hasil->mahasiswa->nama }}</td>
                                        <td class="px-6 py-4">{{ $hasil->mahasiswa->prodi }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap font-semibold">
                                            {{ number_format($hasil->nilai_preferensi, 4) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>

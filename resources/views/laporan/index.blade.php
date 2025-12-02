<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-4">Pilih Periode untuk Generate Laporan</h3>

                    @if ($periode->isEmpty())
                        <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded">
                            Belum ada periode. Silakan buat periode terlebih dahulu.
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
                                            Laporan AHP</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Laporan SAW</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Laporan Penerima</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($periode as $p)
                                        <tr>
                                            <td class="px-6 py-4 font-medium">{{ $p->nama_periode }}</td>
                                            <td class="px-6 py-4">{{ $p->tahun_ajaran }}</td>
                                            <td class="px-6 py-4">
                                                @if ($p->is_active)
                                                    <span
                                                        class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Aktif</span>
                                                @else
                                                    <span
                                                        class="px-2 py-1 bg-gray-100 text-gray-800 text-xs rounded-full">Tidak
                                                        Aktif</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex gap-2">
                                                    <a href="{{ route('laporan.ahp.pdf', $p) }}" target="_blank"
                                                        class="px-3 py-1 bg-red-500 text-white text-sm rounded hover:bg-red-600">
                                                        <i class="fas fa-file-pdf"></i> PDF
                                                    </a>
                                                    <a href="{{ route('laporan.ahp.excel', $p) }}"
                                                        class="px-3 py-1 bg-green-500 text-white text-sm rounded hover:bg-green-600">
                                                        <i class="fas fa-file-excel"></i> Excel
                                                    </a>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex gap-2">
                                                    <a href="{{ route('laporan.saw.pdf', $p) }}" target="_blank"
                                                        class="px-3 py-1 bg-red-500 text-white text-sm rounded hover:bg-red-600">
                                                        <i class="fas fa-file-pdf"></i> PDF
                                                    </a>
                                                    <a href="{{ route('laporan.saw.excel', $p) }}"
                                                        class="px-3 py-1 bg-green-500 text-white text-sm rounded hover:bg-green-600">
                                                        <i class="fas fa-file-excel"></i> Excel
                                                    </a>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex gap-2">
                                                    <a href="{{ route('penerima.downloadPdf', $p) }}" target="_blank"
                                                        class="px-3 py-1 bg-red-500 text-white text-sm rounded hover:bg-red-600">
                                                        <i class="fas fa-file-pdf"></i> PDF
                                                    </a>
                                                    <a href="{{ route('penerima.downloadExcel', $p) }}"
                                                        class="px-3 py-1 bg-green-500 text-white text-sm rounded hover:bg-green-600">
                                                        <i class="fas fa-file-excel"></i> Excel
                                                    </a>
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

            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h3 class="font-bold text-blue-800 mb-2">📊 Keterangan Laporan:</h3>
                <ul class="text-sm text-blue-700 space-y-1">
                    <li><strong>Laporan AHP:</strong> Berisi hasil perbandingan berpasangan dan bobot kriteria</li>
                    <li><strong>Laporan SAW:</strong> Berisi hasil perhitungan normalisasi dan peringkat mahasiswa</li>
                    <li><strong>Laporan Penerima:</strong> Berisi daftar mahasiswa yang diterima sebagai penerima
                        alternatif UKT</li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>

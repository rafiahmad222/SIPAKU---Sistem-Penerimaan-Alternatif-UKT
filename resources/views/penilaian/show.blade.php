<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Penilaian Mahasiswa - {{ $periode->nama_periode }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Daftar Mahasiswa</h3>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIM</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prodi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($mahasiswa as $mhs)
                            <tr>
                                <td class="px-6 py-4">{{ $mhs->nim }}</td>
                                <td class="px-6 py-4">{{ $mhs->nama }}</td>
                                <td class="px-6 py-4">{{ $mhs->prodi }}</td>
                                <td class="px-6 py-4">
                                    @if ($mhs->penilaian->count() >= $kriteria->count())
                                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-sm">✓ Sudah
                                            Dinilai</span>
                                    @elseif($mhs->penilaian->count() > 0)
                                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-sm">⚠ Belum
                                            Lengkap</span>
                                    @else
                                        <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded text-sm">Belum
                                            Dinilai</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('penilaian.form', [$mhs, $periode]) }}"
                                        class="text-blue-600 hover:text-blue-900">
                                        {{ $mhs->penilaian->count() > 0 ? 'Edit Nilai' : 'Input Nilai' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-gray-500">Tidak ada data mahasiswa</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $mahasiswa->links() }}</div>
            </div>

            <div class="mt-4">
                <a href="{{ route('penilaian.index') }}"
                    class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Kembali</a>
            </div>
        </div>
    </div>
</x-app-layout>

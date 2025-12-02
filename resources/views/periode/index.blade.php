<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Periode</h2>
            <a href="{{ route('periode.create') }}" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                + Tambah Periode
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
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama
                                    Periode</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Semester
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tahun
                                    Ajaran</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($periode as $index => $p)
                                <tr>
                                    <td class="px-6 py-4">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4 font-medium">{{ $p->nama_periode }}</td>
                                    <td class="px-6 py-4">{{ $p->semester }}</td>
                                    <td class="px-6 py-4">{{ $p->tahun_ajaran }}</td>
                                    <td class="px-6 py-4">
                                        @if ($p->is_active)
                                            <span
                                                class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Aktif</span>
                                        @else
                                            <span class="px-2 py-1 bg-gray-100 text-gray-800 text-xs rounded-full">Tidak
                                                Aktif</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex gap-2">
                                            @if (!$p->is_active)
                                                <form action="{{ route('periode.activate', $p) }}" method="POST">
                                                    @csrf
                                                    <button type="submit"
                                                        class="px-3 py-1 bg-green-500 text-white text-sm rounded hover:bg-green-600">
                                                        Aktifkan
                                                    </button>
                                                </form>
                                            @endif

                                            <a href="{{ route('periode.edit', $p) }}"
                                                class="px-3 py-1 bg-yellow-500 text-white text-sm rounded hover:bg-yellow-600">
                                                Edit
                                            </a>

                                            <form action="{{ route('periode.destroy', $p) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus periode ini?')">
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
                                        Belum ada periode. Silakan tambah periode baru.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

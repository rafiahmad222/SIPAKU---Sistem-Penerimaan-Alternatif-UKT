<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Perhitungan AHP</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Pilih Periode</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @forelse($periode_list as $p)
                        <a href="{{ route('ahp.show', $p) }}"
                            class="block p-4 border rounded hover:shadow-lg transition {{ $p->is_active ? 'border-blue-500 bg-blue-50' : 'border-gray-300' }}">
                            <h4 class="font-semibold">{{ $p->nama_periode }}</h4>
                            <p class="text-sm text-gray-600">{{ $p->semester }} {{ $p->tahun_ajaran }}</p>
                            @if ($p->is_active)
                                <span
                                    class="text-xs bg-blue-500 text-white px-2 py-1 rounded mt-2 inline-block">Aktif</span>
                            @endif
                        </a>
                    @empty
                        <p class="col-span-3 text-center text-gray-500">Belum ada periode. <a
                                href="{{ route('periode.create') }}" class="text-blue-500">Buat periode baru</a></p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

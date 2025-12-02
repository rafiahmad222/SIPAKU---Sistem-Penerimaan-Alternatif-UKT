<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Perhitungan AHP - {{ $periode->nama_periode }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}</div>
            @endif
            @if (session('warning'))
                <div class="mb-4 bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
                    {{ session('warning') }}</div>
            @endif

            {{-- Panduan Skala Saaty --}}
            <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
                <h3 class="font-semibold mb-2">Skala Perbandingan Saaty:</h3>
                <ul class="text-sm space-y-1">
                    <li><strong>1</strong> = Sama penting</li>
                    <li><strong>3</strong> = Sedikit lebih penting</li>
                    <li><strong>5</strong> = Lebih penting</li>
                    <li><strong>7</strong> = Sangat lebih penting</li>
                    <li><strong>9</strong> = Mutlak lebih penting</li>
                    <li><strong>2, 4, 6, 8</strong> = Nilai antara</li>
                </ul>
            </div>

            {{-- Form Pairwise Comparison --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Perbandingan Berpasangan Kriteria</h3>
                <form action="{{ route('ahp.save', $periode) }}" method="POST">
                    @csrf
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kriteria
                                        1</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Nilai
                                        Perbandingan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kriteria
                                        2</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($kriteria as $i => $k1)
                                    @for ($j = $i + 1; $j < $kriteria->count(); $j++)
                                        @php
                                            $k2 = $kriteria[$j];
                                            $key = $k1->id . '-' . $k2->id;
                                            $existing_value = $existing_comparisons[$key]->nilai_perbandingan ?? 1;
                                        @endphp
                                        <tr>
                                            <td class="px-6 py-4 font-medium">{{ $k1->kode_kriteria }} -
                                                {{ $k1->nama_kriteria }}</td>
                                            <td class="px-6 py-4">
                                                <select name="comparison[{{ $key }}]"
                                                    class="w-full border-gray-300 rounded">
                                                    @for ($val = 9; $val >= 1; $val--)
                                                        <option value="{{ $val }}"
                                                            {{ $existing_value == $val ? 'selected' : '' }}>
                                                            {{ $val }}</option>
                                                    @endfor
                                                    @for ($val = 2; $val <= 9; $val++)
                                                        <option value="{{ 1 / $val }}"
                                                            {{ abs($existing_value - 1 / $val) < 0.001 ? 'selected' : '' }}>
                                                            1/{{ $val }}</option>
                                                    @endfor
                                                </select>
                                            </td>
                                            <td class="px-6 py-4 font-medium">{{ $k2->kode_kriteria }} -
                                                {{ $k2->nama_kriteria }}</td>
                                        </tr>
                                    @endfor
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4 flex gap-2">
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Simpan
                            Perbandingan</button>
                        <a href="{{ route('ahp.index') }}"
                            class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Kembali</a>
                    </div>
                </form>
            </div>

            {{-- Tombol Hitung AHP --}}
            @if ($existing_comparisons->isNotEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <form action="{{ route('ahp.calculate', $periode) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
                            🧮 Hitung Bobot AHP
                        </button>
                    </form>
                </div>
            @endif

            {{-- Hasil Bobot AHP --}}
            @if ($bobot_kriteria->isNotEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4">Hasil Bobot Kriteria (AHP)</h3>

                    {{-- Status Konsistensi --}}
                    <div
                        class="mb-4 p-4 rounded {{ $is_consistent ? 'bg-green-50 border border-green-400' : 'bg-red-50 border border-red-400' }}">
                        <p class="font-semibold">Consistency Ratio (CR): {{ number_format($cr, 4) }}</p>
                        <p class="text-sm">
                            @if ($is_consistent)
                                ✅ Matriks perbandingan KONSISTEN (CR ≤ 0.1)
                            @else
                                ⚠️ Matriks perbandingan TIDAK KONSISTEN (CR > 0.1). Sebaiknya revisi perbandingan.
                            @endif
                        </p>
                    </div>

                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama
                                    Kriteria</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sifat</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bobot</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Persentase
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($bobot_kriteria as $bobot)
                                <tr>
                                    <td class="px-6 py-4 font-semibold">{{ $bobot->kriteria->kode_kriteria }}</td>
                                    <td class="px-6 py-4">{{ $bobot->kriteria->nama_kriteria }}</td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-2 py-1 rounded text-sm {{ $bobot->kriteria->sifat == 'Benefit' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $bobot->kriteria->sifat }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 font-semibold">{{ number_format($bobot->bobot, 6) }}</td>
                                    <td class="px-6 py-4">{{ number_format($bobot->bobot * 100, 2) }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50 font-semibold">
                            <tr>
                                <td colspan="3" class="px-6 py-3 text-right">TOTAL:</td>
                                <td class="px-6 py-3">{{ number_format($bobot_kriteria->sum('bobot'), 6) }}</td>
                                <td class="px-6 py-3">100%</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

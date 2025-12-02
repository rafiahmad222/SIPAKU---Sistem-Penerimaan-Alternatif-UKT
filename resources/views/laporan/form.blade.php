<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Form Penilaian - {{ $mahasiswa->nama }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            {{-- Info Mahasiswa --}}
            <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
                <h3 class="font-semibold mb-2">Informasi Mahasiswa</h3>
                <p><strong>NIM:</strong> {{ $mahasiswa->nim }}</p>
                <p><strong>Nama:</strong> {{ $mahasiswa->nama }}</p>
                <p><strong>Prodi:</strong> {{ $mahasiswa->prodi }}</p>
                <p><strong>Periode:</strong> {{ $periode->nama_periode }}</p>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('penilaian.save') }}" method="POST">
                    @csrf
                    <input type="hidden" name="mahasiswa_id" value="{{ $mahasiswa->id }}">
                    <input type="hidden" name="periode_id" value="{{ $periode->id }}">

                    @foreach ($kriteria as $k)
                        <div class="mb-6 p-4 border rounded">
                            <h4 class="font-semibold text-lg mb-2">{{ $k->kode_kriteria }} - {{ $k->nama_kriteria }}
                            </h4>
                            <p class="text-sm text-gray-600 mb-3">Sifat: <span
                                    class="font-semibold">{{ $k->sifat }}</span></p>

                            @php
                                $nilai_existing = $existing[$k->id]->nilai ?? null;
                            @endphp

                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Masukkan Nilai
                                @if ($k->kode_kriteria == 'C1')
                                    (Pendapatan Orang Tua dalam Rupiah)
                                @elseif($k->kode_kriteria == 'C2')
                                    (Jumlah Tanggungan)
                                @elseif($k->kode_kriteria == 'C3')
                                    (IPK, contoh: 3.50)
                                @elseif($k->kode_kriteria == 'C4')
                                    (Beasiswa dalam Rupiah, isi 0 jika tidak ada)
                                @elseif($k->kode_kriteria == 'C5')
                                    (UKT Saat Ini dalam Rupiah)
                                @endif
                            </label>

                            {{-- ✅ INPUT WITH DATALIST (Dropdown + Manual Input) --}}
                            <input type="number" name="nilai[{{ $k->id }}]"
                                list="datalist-{{ $k->id }}"
                                value="{{ old('nilai.' . $k->id, $nilai_existing) }}" step="0.01" required
                                class="w-full border-gray-300 rounded shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
                                placeholder="Pilih dari dropdown atau ketik manual...">

                            {{-- ✅ DATALIST OPTIONS (Dropdown Suggestions) --}}
                            <datalist id="datalist-{{ $k->id }}">
                                @if ($k->subKriteria->isNotEmpty())
                                    @foreach ($k->subKriteria as $sub)
                                        {{-- Ambil nilai tengah dari range untuk suggestion --}}
                                        @php
                                            $nilai_tengah = ($sub->nilai_min + $sub->nilai_max) / 2;
                                        @endphp
                                        <option value="{{ $nilai_tengah }}"
                                            label="{{ $sub->nama_sub }} ({{ number_format($sub->nilai_min) }} - {{ number_format($sub->nilai_max) }})">
                                    @endforeach
                                @else
                                    {{-- Jika tidak ada sub-kriteria, beri contoh nilai --}}
                                    @if ($k->kode_kriteria == 'C1')
                                        <option value="1000000" label="Rp 1.000.000">
                                        <option value="2000000" label="Rp 2.000.000">
                                        <option value="3000000" label="Rp 3.000.000">
                                        <option value="5000000" label="Rp 5.000.000">
                                        @elseif($k->kode_kriteria == 'C2')
                                        <option value="1" label="1 orang">
                                        <option value="2" label="2 orang">
                                        <option value="3" label="3 orang">
                                        <option value="4" label="4 orang">
                                        <option value="5" label="5 orang">
                                        @elseif($k->kode_kriteria == 'C3')
                                        <option value="2.50" label="IPK 2.50">
                                        <option value="3.00" label="IPK 3.00">
                                        <option value="3.50" label="IPK 3.50">
                                        <option value="4.00" label="IPK 4.00">
                                        @elseif($k->kode_kriteria == 'C4')
                                        <option value="0" label="Tidak ada beasiswa">
                                        <option value="500000" label="Rp 500.000">
                                        <option value="1000000" label="Rp 1.000.000">
                                        <option value="2000000" label="Rp 2.000.000">
                                        @elseif($k->kode_kriteria == 'C5')
                                        <option value="500000" label="Rp 500.000">
                                        <option value="1000000" label="Rp 1.000.000">
                                        <option value="2000000" label="Rp 2.000.000">
                                        <option value="3000000" label="Rp 3.000.000">
                                    @endif
                                @endif
                            </datalist>

                            {{-- Info Sub-Kriteria --}}
                            @if ($k->subKriteria->isNotEmpty())
                                <div class="mt-3 text-sm bg-gray-50 p-3 rounded">
                                    <p class="font-semibold mb-2 text-gray-700">📊 Range Penilaian:</p>
                                    <ul class="space-y-1 text-gray-600">
                                        @foreach ($k->subKriteria as $sub)
                                            <li class="flex items-start">
                                                <span class="text-blue-500 mr-2">•</span>
                                                <span>
                                                    <strong>{{ $sub->nama_sub }}</strong>
                                                    ({{ number_format($sub->nilai_min) }} -
                                                    {{ number_format($sub->nilai_max) }})
                                                    = Skor <span
                                                        class="font-bold text-green-600">{{ $sub->bobot_sub }}</span>
                                                </span>
                                            </li>
                                        @endforeach
                                    </ul>
                                    <p class="text-xs text-gray-500 mt-2">
                                        💡 Tip: Klik pada input untuk melihat pilihan, atau ketik nilai manual
                                    </p>
                                </div>
                            @endif
                        </div>
                    @endforeach

                    <div class="flex gap-2 mt-6">
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                            💾 Simpan Penilaian
                        </button>
                        <a href="{{ route('penilaian.show', $periode) }}"
                            class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                            ← Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

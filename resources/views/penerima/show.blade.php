<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Penentuan Penerima Alternatif UKT - {{ $periode->nama_periode }}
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

            {{-- Form Generate Penerima --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Generate Penerima Otomatis</h3>
                <form action="{{ route('penerima.generate', $periode) }}" method="POST" class="flex gap-4 items-end"
                    onsubmit="return confirm('Yakin generate penerima? Data sebelumnya akan diganti.')">
                    @csrf
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kuota Penerima</label>
                        <input type="number" name="kuota" min="1" required
                            class="w-full border-gray-300 rounded shadow-sm" placeholder="Contoh: 10">
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nominal Alternatif
                            (Opsional)</label>
                        <select name="nominal_alternatif" class="w-full border-gray-300 rounded shadow-sm">
                            <option value="">-- Pilih Golongan UKT --</option>
                            <option value="500000">Golongan I (Rp 500.000)</option>
                            <option value="1000000">Golongan II (Rp 1.000.000)</option>
                            <option value="4500000">Golongan III (Rp 4.500.000)</option>
                            <option value="6000000">Golongan IV (Rp 6.000.000)</option>
                            <option value="7500000">Golongan V (Rp 7.500.000)</option>
                            <option value="9000000">Golongan VI (Rp 9.000.000)</option>
                        </select>
                    </div>
                    <div>
                        <button type="submit"
                            class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">Generate</button>
                    </div>
                </form>
                <p class="text-sm text-gray-600 mt-2">Sistem akan memilih mahasiswa dengan peringkat tertinggi
                    berdasarkan hasil SAW.</p>
            </div>

            {{-- Statistik --}}
            @if ($penerima->isNotEmpty())
                <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
                    <p><strong>Total Penerima:</strong> {{ $total_penerima }} mahasiswa</p>
                </div>
            @endif

            {{-- Daftar Penerima --}}
            @if ($penerima->isNotEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-semibold mb-4">Daftar Penerima Alternatif UKT</h3>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Peringkat
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIM</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prodi</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nilai
                                    Preferensi</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">UKT Saat Ini
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">UKT
                                    Alternatif</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($penerima as $p)
                                <tr class="{{ $p->status == 'Diterima' ? 'bg-green-50' : '' }}">
                                    <td class="px-6 py-4 font-bold">{{ $p->hasilSaw->peringkat }}</td>
                                    <td class="px-6 py-4">{{ $p->mahasiswa->nim }}</td>
                                    <td class="px-6 py-4">{{ $p->mahasiswa->nama }}</td>
                                    <td class="px-6 py-4">{{ $p->mahasiswa->prodi }}</td>
                                    <td class="px-6 py-4">{{ number_format($p->hasilSaw->nilai_preferensi, 4) }}</td>
                                    <td class="px-6 py-4">
                                        <span class="text-gray-700 font-medium">
                                            {{ $p->ukt_saat_ini ? 'Rp ' . number_format($p->ukt_saat_ini, 0, ',', '.') : '-' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-blue-700 font-semibold">
                                            {{ $p->nominal_alternatif ? 'Rp ' . number_format($p->nominal_alternatif, 0, ',', '.') : '-' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-2 py-1 rounded text-sm {{ $p->status == 'Diterima' ? 'bg-green-100 text-green-800' : ($p->status == 'Ditolak' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                            {{ $p->status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <button
                                            onclick="openEditModal({{ $p->id }}, '{{ $p->mahasiswa->nama }}', {{ $p->nominal_alternatif ?? 0 }}, '{{ $p->status }}', '{{ $p->keterangan ?? '' }}')"
                                            class="px-3 py-1 bg-blue-500 text-white text-sm rounded hover:bg-blue-600">
                                            ✏️ Edit
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
                    <p class="text-yellow-700">Belum ada penerima yang ditentukan. Gunakan form di atas untuk generate
                        penerima otomatis.</p>
                </div>
            @endif

            <div class="mt-4">
                <a href="{{ route('penerima.index') }}"
                    class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Kembali</a>
                @if ($penerima->isNotEmpty())
                    <a href="{{ route('penerima.downloadPdf', $periode) }}"
                        class="ml-2 px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">📄 Download PDF</a>
                    <a href="{{ route('penerima.downloadExcel', $periode) }}"
                        class="ml-2 px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">📊 Download Excel</a>
                @endif
            </div>
        </div>
    </div>

    {{-- Modal Edit Penerima --}}
    <div id="editModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Edit Penerima</h3>
                <form id="editForm" method="POST" action="">
                    @csrf
                    @method('POST')

                    <input type="hidden" id="edit_penerima_id" name="penerima_id">

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Mahasiswa</label>
                        <input type="text" id="edit_nama" readonly
                            class="w-full border-gray-300 bg-gray-100 rounded shadow-sm">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nominal Alternatif UKT</label>
                        <select name="nominal_alternatif" id="edit_nominal" required
                            class="w-full border-gray-300 rounded shadow-sm">
                            <option value="">-- Pilih Golongan UKT --</option>
                            <option value="500000">Golongan I (Rp 500.000)</option>
                            <option value="1000000">Golongan II (Rp 1.000.000)</option>
                            <option value="4500000">Golongan III (Rp 4.500.000)</option>
                            <option value="6000000">Golongan IV (Rp 6.000.000)</option>
                            <option value="7500000">Golongan V (Rp 7.500.000)</option>
                            <option value="9000000">Golongan VI (Rp 9.000.000)</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" id="edit_status" required
                            class="w-full border-gray-300 rounded shadow-sm">
                            <option value="Diterima">✅ Diterima</option>
                            <option value="Ditolak">❌ Ditolak</option>
                            <option value="Pending">⏳ Pending</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan (Opsional)</label>
                        <textarea name="keterangan" id="edit_keterangan" rows="3" class="w-full border-gray-300 rounded shadow-sm"
                            placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                    </div>

                    <div class="flex gap-2 justify-end">
                        <button type="button" onclick="closeEditModal()"
                            class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                            💾 Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openEditModal(id, nama, nominal, status, keterangan) {
            document.getElementById('editModal').classList.remove('hidden');
            document.getElementById('edit_penerima_id').value = id;
            document.getElementById('edit_nama').value = nama;
            document.getElementById('edit_nominal').value = nominal > 0 ? nominal : '';
            document.getElementById('edit_status').value = status;
            document.getElementById('edit_keterangan').value = keterangan;

            // Update form action URL
            const form = document.getElementById('editForm');
            form.action = `/penerima/${id}/update-status`;
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeEditModal();
            }
        });

        // Close modal with ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeEditModal();
            }
        });
    </script>
</x-app-layout>

<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use App\Models\HasilSaw;
use App\Models\PenerimaAlternatif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenerimaController extends Controller
{
    public function index()
    {
        $periode_list = Periode::latest()->get();
        $periode_aktif = Periode::where('is_active', true)->first();

        return view('penerima.index', compact('periode_list', 'periode_aktif'));
    }

    public function show(Periode $periode)
    {
        $penerima = PenerimaAlternatif::where('periode_id', $periode->id)
            ->with(['mahasiswa', 'hasilSaw'])
            ->get();

        $hasil_saw = HasilSaw::where('periode_id', $periode->id)
            ->with('mahasiswa')
            ->orderBy('peringkat')
            ->get();

        $total_penerima = $penerima->where('status', 'Diterima')->count();

        // Get UKT levels from sub-kriteria C5
        $ukt_levels = \App\Models\SubKriteria::whereHas('kriteria', function ($q) {
            $q->where('kode_kriteria', 'C5');
        })->orderBy('bobot_sub', 'desc')->get();

        // Get kriteria C5 untuk ambil UKT saat ini
        $kriteria_c5 = \App\Models\Kriteria::where('kode_kriteria', 'C5')->first();

        // Ambil UKT saat ini dari penilaian untuk setiap mahasiswa
        foreach ($penerima as $p) {
            $penilaian_c5 = \App\Models\Penilaian::where('mahasiswa_id', $p->mahasiswa_id)
                ->where('periode_id', $periode->id)
                ->where('kriteria_id', $kriteria_c5->id)
                ->first();

            $p->ukt_saat_ini = $penilaian_c5 ? $penilaian_c5->nilai : null;
        }

        return view('penerima.show', compact('periode', 'penerima', 'hasil_saw', 'total_penerima', 'ukt_levels'));
    }

    public function generate(Request $request, Periode $periode)
    {
        $validated = $request->validate([
            'kuota' => 'required|integer|min:1',
            'nominal_alternatif' => 'nullable|numeric|min:0',
        ]);

        // Cek apakah SAW sudah dihitung
        $hasil_saw = HasilSaw::where('periode_id', $periode->id)
            ->orderBy('peringkat')
            ->get();

        if ($hasil_saw->isEmpty()) {
            return redirect()->back()
                ->with('error', 'Hitung SAW terlebih dahulu');
        }

        $kuota = $validated['kuota'];

        if ($kuota > $hasil_saw->count()) {
            return redirect()->back()
                ->with('error', 'Kuota melebihi jumlah mahasiswa yang dinilai');
        }

        DB::beginTransaction();
        try {
            // Hapus penerima lama untuk periode ini
            PenerimaAlternatif::where('periode_id', $periode->id)->delete();

            // Ambil top N berdasarkan peringkat
            $top_mahasiswa = $hasil_saw->take($kuota);

            foreach ($top_mahasiswa as $hasil) {
                PenerimaAlternatif::create([
                    'mahasiswa_id' => $hasil->mahasiswa_id,
                    'periode_id' => $periode->id,
                    'hasil_saw_id' => $hasil->id,
                    'nominal_alternatif' => $validated['nominal_alternatif'] ?? null,
                    'status' => 'Diterima',
                    'is_manual_override' => false,
                    'created_by' => Auth::id(),
                ]);
            }

            DB::commit();

            return redirect()->route('penerima.show', $periode)
                ->with('success', 'Berhasil menentukan ' . $kuota . ' penerima alternatif UKT');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal generate penerima: ' . $e->getMessage());
        }
    }

    public function updateStatus(Request $request, PenerimaAlternatif $penerima)
    {
        $validated = $request->validate([
            'status' => 'required|in:Diterima,Ditolak,Pending',
            'keterangan' => 'nullable|string',
            'nominal_alternatif' => 'nullable|numeric|min:0',
        ]);

        $penerima->update([
            'status' => $validated['status'],
            'keterangan' => $validated['keterangan'] ?? $penerima->keterangan,
            'nominal_alternatif' => $validated['nominal_alternatif'] ?? $penerima->nominal_alternatif,
            'is_manual_override' => true,
        ]);

        return redirect()->back()
            ->with('success', 'Status penerima berhasil diupdate');
    }

    // ========== DOWNLOAD LAPORAN PENERIMA ==========

    public function downloadPdf(Periode $periode)
    {
        $penerima = PenerimaAlternatif::where('periode_id', $periode->id)
            ->with(['mahasiswa', 'hasilSaw'])
            ->get();

        if ($penerima->isEmpty()) {
            return redirect()->back()->with('error', 'Belum ada data penerima untuk periode ini');
        }

        // Get kriteria C5 untuk ambil UKT saat ini
        $kriteria_c5 = \App\Models\Kriteria::where('kode_kriteria', 'C5')
            ->where('is_active', true)
            ->first();

        // Ambil UKT saat ini dari penilaian untuk setiap mahasiswa
        if ($kriteria_c5) {
            // Ambil semua penilaian C5 sekaligus untuk efisiensi
            $mahasiswa_ids = $penerima->pluck('mahasiswa_id')->toArray();
            $penilaian_c5_data = \App\Models\Penilaian::where('periode_id', $periode->id)
                ->where('kriteria_id', $kriteria_c5->id)
                ->whereIn('mahasiswa_id', $mahasiswa_ids)
                ->get()
                ->keyBy('mahasiswa_id');

            foreach ($penerima as $p) {
                $p->ukt_saat_ini = isset($penilaian_c5_data[$p->mahasiswa_id])
                    ? $penilaian_c5_data[$p->mahasiswa_id]->nilai
                    : 0;
            }
        } else {
            // Jika kriteria C5 tidak ditemukan, set default 0
            foreach ($penerima as $p) {
                $p->ukt_saat_ini = 0;
            }
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.penerima-pdf', compact('periode', 'penerima'))
            ->setPaper('a4', 'landscape');

        $filename = 'Laporan_Penerima_' . str_replace(['/', '\\', ' '], '_', $periode->nama_periode) . '.pdf';

        return $pdf->download($filename);
    }

    public function downloadExcel(Periode $periode)
    {
        $penerima = PenerimaAlternatif::where('periode_id', $periode->id)
            ->with(['mahasiswa', 'hasilSaw'])
            ->get();

        if ($penerima->isEmpty()) {
            return redirect()->back()->with('error', 'Belum ada data penerima untuk periode ini');
        }

        $filename = 'Laporan_Penerima_' . str_replace(['/', '\\', ' '], '_', $periode->nama_periode) . '.xlsx';

        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\PenerimaExport($periode), $filename);
    }
}

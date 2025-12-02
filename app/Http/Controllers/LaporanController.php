<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use App\Models\BobotKriteria;
use App\Models\HasilSaw;
use App\Models\PenerimaAlternatif;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AhpExport;
use App\Exports\SawExport;
use App\Exports\PenerimaExport;

class LaporanController extends Controller
{
    public function index()
    {
        $periode = Periode::latest()->get();
        return view('laporan.index', compact('periode'));
    }

    // ========== LAPORAN AHP ==========
    public function ahpPdf(Periode $periode)
    {
        $bobot = BobotKriteria::where('periode_id', $periode->id)
            ->with('kriteria')
            ->get();

        if ($bobot->isEmpty()) {
            return redirect()->back()->with('error', 'Data AHP belum ada');
        }

        $cr = $bobot->first()->consistency_ratio;
        $is_consistent = $bobot->first()->is_consistent;

        $pdf = Pdf::loadView('laporan.ahp-pdf', compact('periode', 'bobot', 'cr', 'is_consistent'));
        $filename = 'Laporan_AHP_' . str_replace(['/', '\\'], '_', $periode->nama_periode) . '.pdf';
        return $pdf->download($filename);
    }

    public function ahpExcel(Periode $periode)
    {
        $filename = 'Laporan_AHP_' . str_replace(['/', '\\'], '_', $periode->nama_periode) . '.xlsx';
        return Excel::download(new AhpExport($periode), $filename);
    }

    // ========== LAPORAN SAW ==========
    public function sawPdf(Periode $periode)
    {
        $hasil = HasilSaw::where('periode_id', $periode->id)
            ->with('mahasiswa')
            ->orderBy('peringkat')
            ->get();

        if ($hasil->isEmpty()) {
            return redirect()->back()->with('error', 'Data SAW belum ada');
        }

        $pdf = Pdf::loadView('laporan.saw-pdf', compact('periode', 'hasil'));
        $filename = 'Laporan_SAW_' . str_replace(['/', '\\'], '_', $periode->nama_periode) . '.pdf';
        return $pdf->download($filename);
    }

    public function sawExcel(Periode $periode)
    {
        $filename = 'Laporan_SAW_' . str_replace(['/', '\\'], '_', $periode->nama_periode) . '.xlsx';
        return Excel::download(new SawExport($periode), $filename);
    }

    // ========== LAPORAN PENERIMA ==========
    public function penerimaPdf(Periode $periode)
    {
        $penerima = PenerimaAlternatif::where('periode_id', $periode->id)
            ->where('status', 'Diterima')
            ->with(['mahasiswa', 'hasilSaw'])
            ->get();

        if ($penerima->isEmpty()) {
            return redirect()->back()->with('error', 'Data penerima belum ada');
        }

        $pdf = Pdf::loadView('laporan.penerima-pdf', compact('periode', 'penerima'));
        $filename = 'Laporan_Penerima_' . str_replace(['/', '\\'], '_', $periode->nama_periode) . '.pdf';
        return $pdf->download($filename);
    }

    public function penerimaExcel(Periode $periode)
    {
        $filename = 'Laporan_Penerima_' . str_replace(['/', '\\'], '_', $periode->nama_periode) . '.xlsx';
        return Excel::download(new PenerimaExport($periode), $filename);
    }
}

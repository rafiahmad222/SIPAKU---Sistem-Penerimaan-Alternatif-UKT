<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Periode;
use App\Models\Kriteria;
use App\Models\HasilSaw;
use App\Models\BobotKriteria;
use App\Models\PenerimaAlternatif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $periode_aktif = Periode::where('is_active', true)->first();

        $data = [
            'periode_aktif' => $periode_aktif,
            'total_mahasiswa' => Mahasiswa::count(),
            'total_kriteria' => Kriteria::count(),
            'total_periode' => Periode::count(),
            'total_penerima' => 0,
            'status_ahp' => false,
            'status_saw' => false,
            'top_mahasiswa' => collect([]), // ✅ GUNAKAN collect([]) untuk array kosong
        ];

        if ($periode_aktif) {
            $data['total_penerima'] = PenerimaAlternatif::where('periode_id', $periode_aktif->id)
                ->where('status', 'Diterima')
                ->count();

            $data['status_ahp'] = BobotKriteria::where('periode_id', $periode_aktif->id)->exists();
            $data['status_saw'] = HasilSaw::where('periode_id', $periode_aktif->id)->exists();

            // ✅ SUDAH COLLECTION dari query
            $data['top_mahasiswa'] = HasilSaw::where('periode_id', $periode_aktif->id)
                ->with('mahasiswa')
                ->orderBy('peringkat', 'asc')
                ->limit(5)
                ->get(); // Ini sudah Collection
        }

        return view('dashboard', $data);
        // public function index()
        // {
        //     $periode_aktif = Periode::where('is_active', true)->first();

        //     // Total mahasiswa
        //     $total_mahasiswa = Mahasiswa::count();

        //     // Total penerima periode aktif
        //     $total_penerima = 0;
        //     if ($periode_aktif) {
        //         $total_penerima = PenerimaAlternatif::where('periode_id', $periode_aktif->id)
        //             ->where('status', 'Diterima')
        //             ->count();
        //     }

        //     // Total kriteria aktif
        //     $total_kriteria = Kriteria::where('is_active', true)->count();

        //     // Total periode
        //     $total_periode = Periode::count();

        //     // Data untuk grafik penerima per periode (5 periode terakhir)
        //     $grafik_penerima = Periode::with(['penerimaAlternatif' => function ($q) {
        //         $q->where('status', 'Diterima');
        //     }])
        //         ->latest()
        //         ->take(5)
        //         ->get()
        //         ->map(function ($periode) {
        //             return [
        //                 'nama' => $periode->nama_periode,
        //                 'jumlah' => $periode->penerimaAlternatif->count()
        //             ];
        //         });

        //     // Top 5 mahasiswa periode aktif
        //     $top_mahasiswa = [];
        //     if ($periode_aktif) {
        //         $top_mahasiswa = HasilSaw::with('mahasiswa')
        //             ->where('periode_id', $periode_aktif->id)
        //             ->orderBy('peringkat', 'asc')
        //             ->take(5)
        //             ->get();
        //     }

        //     // Status perhitungan AHP & SAW
        //     $status_ahp = false;
        //     $status_saw = false;

        //     if ($periode_aktif) {
        //         $status_ahp = DB::table('bobot_kriteria')
        //             ->where('periode_id', $periode_aktif->id)
        //             ->exists();

        //         $status_saw = HasilSaw::where('periode_id', $periode_aktif->id)->exists();
        //     }

        //     return view('dashboard', compact(
        //         'periode_aktif',
        //         'total_mahasiswa',
        //         'total_penerima',
        //         'total_kriteria',
        //         'total_periode',
        //         'grafik_penerima',
        //         'top_mahasiswa',
        //         'status_ahp',
        //         'status_saw'
        //     ));
    }
}

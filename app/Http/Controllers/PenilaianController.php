<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use App\Models\Mahasiswa;
use App\Models\Kriteria;
use App\Models\SubKriteria;
use App\Models\Penilaian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenilaianController extends Controller
{
    public function index()
    {
        $periode_list = Periode::latest()->get();
        $periode_aktif = Periode::where('is_active', true)->first();

        return view('penilaian.index', compact('periode_list', 'periode_aktif'));
    }

    public function show(Periode $periode)
    {
        $mahasiswa = Mahasiswa::with(['penilaian' => function ($q) use ($periode) {
            $q->where('periode_id', $periode->id);
        }])->paginate(15);

        $kriteria = Kriteria::active()->get();

        return view('penilaian.show', compact('periode', 'mahasiswa', 'kriteria'));
    }

    public function form(Mahasiswa $mahasiswa, Periode $periode)
    {
        $kriteria = Kriteria::active()->with('subKriteria')->get();

        // Ambil penilaian yang sudah ada
        $existing = Penilaian::where('mahasiswa_id', $mahasiswa->id)
            ->where('periode_id', $periode->id)
            ->get()
            ->keyBy('kriteria_id');

        // Get UKT levels from sub-kriteria C5
        $ukt_levels = SubKriteria::whereHas('kriteria', function ($q) {
            $q->where('kode_kriteria', 'C5');
        })->orderBy('bobot_sub', 'desc')->get();

        return view('penilaian.form', compact('mahasiswa', 'periode', 'kriteria', 'existing', 'ukt_levels'));
    }

    public function save(Request $request)
    {
        $validated = $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswa,id',
            'periode_id' => 'required|exists:periode,id',
            'nilai' => 'required|array',
            'nilai.*' => 'required|numeric',
        ]);

        DB::beginTransaction();
        try {
            // Hapus penilaian lama
            Penilaian::where('mahasiswa_id', $validated['mahasiswa_id'])
                ->where('periode_id', $validated['periode_id'])
                ->delete();

            // Simpan penilaian baru
            foreach ($validated['nilai'] as $kriteria_id => $nilai) {
                // Cari sub-kriteria yang sesuai berdasarkan range
                $kriteria = Kriteria::find($kriteria_id);
                $subKriteria = SubKriteria::where('kriteria_id', $kriteria_id)
                    ->where('nilai_min', '<=', $nilai)
                    ->where('nilai_max', '>=', $nilai)
                    ->first();

                $bobot_sub = $subKriteria ? $subKriteria->bobot_sub : null;

                Penilaian::create([
                    'mahasiswa_id' => $validated['mahasiswa_id'],
                    'kriteria_id' => $kriteria_id,
                    'periode_id' => $validated['periode_id'],
                    'nilai' => $nilai,
                    'bobot_sub' => $bobot_sub,
                    'created_by' => Auth::id(),
                ]);
            }

            DB::commit();

            return redirect()->route('penilaian.show', $validated['periode_id'])
                ->with('success', 'Penilaian berhasil disimpan');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }
}

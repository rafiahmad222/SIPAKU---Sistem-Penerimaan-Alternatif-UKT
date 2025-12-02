<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use App\Models\Mahasiswa;
use App\Models\Kriteria;
use App\Models\BobotKriteria;
use App\Models\Penilaian;
use App\Models\HasilSaw;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SawController extends Controller
{
    public function index()
    {
        $periode_list = Periode::latest()->get();
        $periode_aktif = Periode::where('is_active', true)->first();

        return view('saw.index', compact('periode_list', 'periode_aktif'));
    }

    public function show(Periode $periode)
    {
        $hasil = HasilSaw::where('periode_id', $periode->id)
            ->with('mahasiswa')
            ->orderBy('peringkat')
            ->get();

        $kriteria = Kriteria::active()->get();
        $bobot = BobotKriteria::where('periode_id', $periode->id)
            ->with('kriteria')
            ->get()
            ->keyBy('kriteria_id');

        return view('saw.show', compact('periode', 'hasil', 'kriteria', 'bobot'));
    }

    public function calculate(Request $request, Periode $periode)
    {
        // Cek apakah AHP sudah dihitung
        $bobot = BobotKriteria::where('periode_id', $periode->id)->get();

        if ($bobot->isEmpty()) {
            return redirect()->back()
                ->with('error', 'Hitung bobot AHP terlebih dahulu');
        }

        // Cek apakah ada penilaian
        $count_penilaian = Penilaian::where('periode_id', $periode->id)->count();

        if ($count_penilaian == 0) {
            return redirect()->back()
                ->with('error', 'Belum ada data penilaian mahasiswa');
        }

        DB::beginTransaction();
        try {
            // Ambil semua mahasiswa yang sudah dinilai
            $mahasiswa_ids = Penilaian::where('periode_id', $periode->id)
                ->distinct()
                ->pluck('mahasiswa_id');

            $kriteria = Kriteria::active()->get();
            $bobot_map = $bobot->keyBy('kriteria_id');

            // Build matriks keputusan
            $matrix = [];
            foreach ($mahasiswa_ids as $mhs_id) {
                $row = [];
                foreach ($kriteria as $k) {
                    $penilaian = Penilaian::where('mahasiswa_id', $mhs_id)
                        ->where('kriteria_id', $k->id)
                        ->where('periode_id', $periode->id)
                        ->first();

                    // Gunakan bobot_sub yang sudah dikonversi
                    $row[$k->id] = $penilaian ? $penilaian->bobot_sub : 0;
                }
                $matrix[$mhs_id] = $row;
            }

            // Normalisasi matriks
            $normalized = $this->normalizeMatrix($matrix, $kriteria);

            // Hitung nilai preferensi
            $preferences = [];
            foreach ($mahasiswa_ids as $mhs_id) {
                $total = 0;
                foreach ($kriteria as $k) {
                    $w = $bobot_map[$k->id]->bobot ?? 0;
                    $r = $normalized[$mhs_id][$k->id] ?? 0;
                    $total += $w * $r;
                }
                $preferences[$mhs_id] = $total;
            }

            // Urutkan berdasarkan nilai preferensi
            arsort($preferences);

            // Hapus hasil SAW lama untuk periode ini
            HasilSaw::where('periode_id', $periode->id)->delete();

            // Simpan hasil SAW
            $rank = 1;
            foreach ($preferences as $mhs_id => $nilai) {
                HasilSaw::create([
                    'mahasiswa_id' => $mhs_id,
                    'periode_id' => $periode->id,
                    'nilai_preferensi' => $nilai,
                    'peringkat' => $rank++,
                ]);
            }

            DB::commit();

            return redirect()->route('saw.show', $periode)
                ->with('success', 'Perhitungan SAW berhasil! Total ' . count($preferences) . ' mahasiswa diurutkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menghitung SAW: ' . $e->getMessage());
        }
    }

    public function detail(Periode $periode, Mahasiswa $mahasiswa)
    {
        $hasil = HasilSaw::where('periode_id', $periode->id)
            ->where('mahasiswa_id', $mahasiswa->id)
            ->first();

        if (!$hasil) {
            return redirect()->back()
                ->with('error', 'Data tidak ditemukan');
        }

        $penilaian = Penilaian::where('mahasiswa_id', $mahasiswa->id)
            ->where('periode_id', $periode->id)
            ->with(['kriteria', 'kriteria.subKriteria'])
            ->get();

        $bobot = BobotKriteria::where('periode_id', $periode->id)
            ->with('kriteria')
            ->get()
            ->keyBy('kriteria_id');

        return view('saw.detail', compact('periode', 'mahasiswa', 'hasil', 'penilaian', 'bobot'));
    }

    /**
     * Normalisasi matriks SAW
     */
    private function normalizeMatrix($matrix, $kriteria)
    {
        $normalized = [];

        foreach ($kriteria as $k) {
            $column = array_column($matrix, $k->id);

            if ($k->sifat == 'Benefit') {
                // Benefit: Rij / max(Rij)
                // Semakin besar nilai semakin baik
                $max = max($column);
                foreach ($matrix as $mhs_id => $row) {
                    $normalized[$mhs_id][$k->id] = $max > 0 ? $row[$k->id] / $max : 0;
                }
            } else {
                // Cost: min(Rij) / Rij
                // Semakin kecil nilai semakin baik
                // Karena sudah menggunakan bobot_sub yang terbalik (rendah=5, tinggi=1)
                // maka normalisasi untuk Cost tetap sama seperti Benefit
                $max = max($column);
                foreach ($matrix as $mhs_id => $row) {
                    $normalized[$mhs_id][$k->id] = $max > 0 ? $row[$k->id] / $max : 0;
                }
            }
        }

        return $normalized;
    }
}

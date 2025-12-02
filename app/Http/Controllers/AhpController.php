<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use App\Models\Kriteria;
use App\Models\PairwiseComparison;
use App\Models\BobotKriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AhpController extends Controller
{
    // Random Index untuk consistency ratio
    private $randomIndex = [
        1 => 0,
        2 => 0,
        3 => 0.58,
        4 => 0.90,
        5 => 1.12,
        6 => 1.24,
        7 => 1.32,
        8 => 1.41,
        9 => 1.45,
        10 => 1.49,
    ];

    public function index()
    {
        $periode_list = Periode::latest()->get();
        $periode_aktif = Periode::where('is_active', true)->first();

        return view('ahp.index', compact('periode_list', 'periode_aktif'));
    }

    public function show(Periode $periode)
    {
        $kriteria = Kriteria::active()->get();
        $n = $kriteria->count();

        if ($n < 2) {
            return redirect()->route('ahp.index')
                ->with('error', 'Minimal 2 kriteria aktif diperlukan untuk AHP');
        }

        // Ambil data pairwise yang sudah ada
        $existing_comparisons = PairwiseComparison::where('periode_id', $periode->id)
            ->get()
            ->keyBy(function ($item) {
                return $item->kriteria_1_id . '-' . $item->kriteria_2_id;
            });

        // Ambil bobot yang sudah dihitung
        $bobot_kriteria = BobotKriteria::where('periode_id', $periode->id)
            ->with('kriteria')
            ->get();

        $cr = null;
        $is_consistent = true;

        if ($bobot_kriteria->isNotEmpty()) {
            $cr = $bobot_kriteria->first()->consistency_ratio;
            $is_consistent = $bobot_kriteria->first()->is_consistent;
        }

        return view('ahp.show', compact(
            'periode',
            'kriteria',
            'existing_comparisons',
            'bobot_kriteria',
            'cr',
            'is_consistent'
        ));
    }

    public function save(Request $request, Periode $periode)
    {
        $kriteria = Kriteria::active()->get();
        $comparisons = $request->input('comparison', []);

        DB::beginTransaction();
        try {
            // Hapus comparison yang ada untuk periode ini
            PairwiseComparison::where('periode_id', $periode->id)->delete();

            // Simpan comparison baru
            foreach ($comparisons as $key => $value) {
                list($k1_id, $k2_id) = explode('-', $key);

                if ($value != 0) {
                    PairwiseComparison::create([
                        'periode_id' => $periode->id,
                        'kriteria_1_id' => $k1_id,
                        'kriteria_2_id' => $k2_id,
                        'nilai_perbandingan' => $value,
                        'created_by' => Auth::id(),
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('ahp.show', $periode)
                ->with('success', 'Perbandingan berpasangan berhasil disimpan');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function calculate(Request $request, Periode $periode)
    {
        $kriteria = Kriteria::active()->get();
        $n = $kriteria->count();

        if ($n < 2) {
            return redirect()->back()
                ->with('error', 'Minimal 2 kriteria diperlukan');
        }

        // Build matriks pairwise
        $matrix = $this->buildPairwiseMatrix($periode, $kriteria);

        // Normalisasi matriks
        $normalized = $this->normalizeMatrix($matrix, $n);

        // Hitung bobot (rata-rata per baris)
        $weights = $this->calculateWeights($normalized, $n);

        // Hitung Consistency Ratio
        $cr = $this->calculateConsistencyRatio($matrix, $weights, $n);

        // Simpan bobot ke database
        DB::beginTransaction();
        try {
            // Hapus bobot lama
            BobotKriteria::where('periode_id', $periode->id)->delete();

            // Simpan bobot baru
            $index = 0;
            foreach ($kriteria as $k) {
                BobotKriteria::create([
                    'periode_id' => $periode->id,
                    'kriteria_id' => $k->id,
                    'bobot' => $weights[$index],
                    'consistency_ratio' => $cr,
                    'is_consistent' => $cr <= 0.1,
                ]);
                $index++;
            }

            DB::commit();

            $message = $cr <= 0.1
                ? "Perhitungan AHP berhasil! CR = " . round($cr, 4) . " (Konsisten)"
                : "Perhitungan selesai, namun CR = " . round($cr, 4) . " (Tidak Konsisten, sebaiknya revisi perbandingan)";

            return redirect()->route('ahp.show', $periode)
                ->with($cr <= 0.1 ? 'success' : 'warning', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menghitung: ' . $e->getMessage());
        }
    }

    /**
     * Build matriks pairwise dari database
     */
    private function buildPairwiseMatrix($periode, $kriteria)
    {
        $n = $kriteria->count();
        $matrix = array_fill(0, $n, array_fill(0, $n, 1)); // Inisialisasi dengan 1

        $comparisons = PairwiseComparison::where('periode_id', $periode->id)->get();

        foreach ($comparisons as $comp) {
            $i = $kriteria->search(fn($k) => $k->id == $comp->kriteria_1_id);
            $j = $kriteria->search(fn($k) => $k->id == $comp->kriteria_2_id);

            if ($i !== false && $j !== false) {
                $matrix[$i][$j] = $comp->nilai_perbandingan;
                $matrix[$j][$i] = 1 / $comp->nilai_perbandingan; // Reciprocal
            }
        }

        return $matrix;
    }

    /**
     * Normalisasi matriks
     */
    private function normalizeMatrix($matrix, $n)
    {
        $normalized = array_fill(0, $n, array_fill(0, $n, 0));

        // Hitung total kolom
        $columnSums = array_fill(0, $n, 0);
        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $columnSums[$j] += $matrix[$i][$j];
            }
        }

        // Normalisasi setiap elemen
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $normalized[$i][$j] = $matrix[$i][$j] / $columnSums[$j];
            }
        }

        return $normalized;
    }

    /**
     * Hitung bobot (rata-rata baris)
     */
    private function calculateWeights($normalized, $n)
    {
        $weights = [];

        for ($i = 0; $i < $n; $i++) {
            $sum = 0;
            for ($j = 0; $j < $n; $j++) {
                $sum += $normalized[$i][$j];
            }
            $weights[] = $sum / $n;
        }

        return $weights;
    }

    /**
     * Hitung Consistency Ratio (CR)
     */
    private function calculateConsistencyRatio($matrix, $weights, $n)
    {
        // Hitung weighted sum vector
        $weightedSum = array_fill(0, $n, 0);
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $weightedSum[$i] += $matrix[$i][$j] * $weights[$j];
            }
        }

        // Hitung consistency vector
        $consistencyVector = [];
        for ($i = 0; $i < $n; $i++) {
            $consistencyVector[] = $weightedSum[$i] / $weights[$i];
        }

        // Lambda max
        $lambdaMax = array_sum($consistencyVector) / $n;

        // Consistency Index (CI)
        $ci = ($lambdaMax - $n) / ($n - 1);

        // Consistency Ratio (CR)
        $ri = $this->randomIndex[$n] ?? 1.49;
        $cr = $ci / $ri;

        return $cr;
    }
}

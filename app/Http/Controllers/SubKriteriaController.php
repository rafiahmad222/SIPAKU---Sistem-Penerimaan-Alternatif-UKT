<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\SubKriteria;
use Illuminate\Http\Request;

class SubKriteriaController extends Controller
{
    /**
     * Display a listing of sub-kriteria for specific kriteria.
     */
    public function index(Kriteria $kriteria)
    {
        $subKriteria = SubKriteria::where('kriteria_id', $kriteria->id)
            ->orderBy('nilai_min', 'asc')
            ->get();

        return view('sub-kriteria.index', compact('kriteria', 'subKriteria'));
    }

    /**
     * Show the form for creating a new sub-kriteria.
     */
    public function create(Kriteria $kriteria)
    {
        return view('sub-kriteria.create', compact('kriteria'));
    }

    /**
     * Store a newly created sub-kriteria in storage.
     */
    public function store(Request $request, Kriteria $kriteria)
    {
        $validated = $request->validate([
            'nama_sub' => 'required|string|max:255',
            'nilai_min' => 'required|numeric',
            'nilai_max' => 'required|numeric|gt:nilai_min',
            'bobot_sub' => 'required|integer|min:1|max:5',
            'keterangan' => 'nullable|string',
        ], [
            'nilai_max.gt' => 'Nilai maksimum harus lebih besar dari nilai minimum',
        ]);

        $kriteria->subKriteria()->create($validated);

        return redirect()
            ->route('sub-kriteria.index', $kriteria)
            ->with('success', 'Sub-kriteria berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified sub-kriteria.
     */
    public function edit(Kriteria $kriteria, SubKriteria $subKriteria)
    {
        // Pastikan sub-kriteria ini milik kriteria yang benar
        if ($subKriteria->kriteria_id !== $kriteria->id) {
            abort(404);
        }

        return view('sub-kriteria.edit', compact('kriteria', 'subKriteria'));
    }

    /**
     * Update the specified sub-kriteria in storage.
     */
    public function update(Request $request, Kriteria $kriteria, SubKriteria $subKriteria)
    {
        // Pastikan sub-kriteria ini milik kriteria yang benar
        if ($subKriteria->kriteria_id !== $kriteria->id) {
            abort(404);
        }

        $validated = $request->validate([
            'nama_sub' => 'required|string|max:255',
            'nilai_min' => 'required|numeric',
            'nilai_max' => 'required|numeric|gt:nilai_min',
            'bobot_sub' => 'required|integer|min:1|max:5',
            'keterangan' => 'nullable|string',
        ], [
            'nilai_max.gt' => 'Nilai maksimum harus lebih besar dari nilai minimum',
        ]);

        $subKriteria->update($validated);

        return redirect()
            ->route('sub-kriteria.index', $kriteria)
            ->with('success', 'Sub-kriteria berhasil diperbarui!');
    }

    /**
     * Remove the specified sub-kriteria from storage.
     */
    public function destroy(Kriteria $kriteria, SubKriteria $subKriteria)
    {
        // Pastikan sub-kriteria ini milik kriteria yang benar
        if ($subKriteria->kriteria_id !== $kriteria->id) {
            abort(404);
        }

        $subKriteria->delete();

        return redirect()
            ->route('sub-kriteria.index', $kriteria)
            ->with('success', 'Sub-kriteria berhasil dihapus!');
    }
}

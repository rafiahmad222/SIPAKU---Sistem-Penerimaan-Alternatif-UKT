<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriteria = Kriteria::withCount('subKriteria')->orderBy('urutan')->get();
        return view('kriteria.index', compact('kriteria'));
    }

    public function create()
    {
        $next_urutan = Kriteria::max('urutan') + 1;
        return view('kriteria.create', compact('next_urutan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_kriteria' => 'required|unique:kriteria,kode_kriteria|max:10',
            'nama_kriteria' => 'required|max:100',
            'sifat' => 'required|in:Benefit,Cost',
            'keterangan' => 'nullable',
            'urutan' => 'required|integer',
        ]);

        Kriteria::create($validated);

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil ditambahkan');
    }

    public function show(Kriteria $kriteria)
    {
        $kriteria->load('subKriteria');
        return view('kriteria.show', compact('kriteria'));
    }

    public function edit(Kriteria $kriteria)
    {
        return view('kriteria.edit', compact('kriteria'));
    }

    public function update(Request $request, Kriteria $kriteria)
    {
        $validated = $request->validate([
            'kode_kriteria' => 'required|max:10|unique:kriteria,kode_kriteria,' . $kriteria->id,
            'nama_kriteria' => 'required|max:100',
            'sifat' => 'required|in:Benefit,Cost',
            'keterangan' => 'nullable',
            'urutan' => 'required|integer',
            'is_active' => 'boolean',
        ]);

        $kriteria->update($validated);

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil diupdate');
    }

    public function destroy(Kriteria $kriteria)
    {
        $kriteria->delete();

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil dihapus');
    }
}

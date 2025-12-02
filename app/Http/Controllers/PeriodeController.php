<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use Illuminate\Http\Request;

class PeriodeController extends Controller
{
    public function index()
    {
        $periode = Periode::latest()->paginate(10);
        return view('periode.index', compact('periode'));
    }

    public function create()
    {
        return view('periode.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_periode' => 'required|max:50',
            'semester' => 'required|in:Gasal,Genap',
            'tahun_ajaran' => 'required|max:20',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
        ]);

        Periode::create($validated);

        return redirect()->route('periode.index')
            ->with('success', 'Periode berhasil ditambahkan');
    }

    public function show(Periode $periode)
    {
        $periode->load(['bobotKriteria.kriteria', 'hasilSaw.mahasiswa', 'penerimaAlternatif']);
        return view('periode.show', compact('periode'));
    }

    public function edit(Periode $periode)
    {
        return view('periode.edit', compact('periode'));
    }

    public function update(Request $request, Periode $periode)
    {
        $validated = $request->validate([
            'nama_periode' => 'required|max:50',
            'semester' => 'required|in:Gasal,Genap',
            'tahun_ajaran' => 'required|max:20',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
        ]);

        $periode->update($validated);

        return redirect()->route('periode.index')
            ->with('success', 'Periode berhasil diupdate');
    }

    public function destroy(Periode $periode)
    {
        if ($periode->is_active) {
            return redirect()->route('periode.index')
                ->with('error', 'Periode aktif tidak dapat dihapus');
        }

        $periode->delete();

        return redirect()->route('periode.index')
            ->with('success', 'Periode berhasil dihapus');
    }

    public function activate(Periode $periode)
    {
        // Nonaktifkan semua periode
        Periode::query()->update(['is_active' => false]);

        // Aktifkan periode yang dipilih
        $periode->update(['is_active' => true]);

        return redirect()->route('periode.index')
            ->with('success', 'Periode ' . $periode->nama_periode . ' berhasil diaktifkan');
    }
}

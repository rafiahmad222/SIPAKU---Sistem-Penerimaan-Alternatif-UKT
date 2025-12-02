<?php

namespace App\Exports;

use App\Models\HasilSaw;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SawExport implements FromCollection, WithHeadings, WithMapping
{
    protected $periode;

    public function __construct($periode)
    {
        $this->periode = $periode;
    }

    public function collection()
    {
        return HasilSaw::where('periode_id', $this->periode->id)
            ->with('mahasiswa')
            ->orderBy('peringkat')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Peringkat',
            'NIM',
            'Nama Mahasiswa',
            'Prodi',
            'Nilai Preferensi'
        ];
    }

    public function map($hasil): array
    {
        return [
            $hasil->peringkat,
            $hasil->mahasiswa->nim,
            $hasil->mahasiswa->nama,
            $hasil->mahasiswa->prodi,
            round($hasil->nilai_preferensi, 6)
        ];
    }
}

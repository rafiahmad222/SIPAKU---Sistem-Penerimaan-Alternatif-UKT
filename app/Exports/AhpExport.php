<?php

namespace App\Exports;

use App\Models\BobotKriteria;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AhpExport implements FromCollection, WithHeadings, WithMapping
{
    protected $periode;

    public function __construct($periode)
    {
        $this->periode = $periode;
    }

    public function collection()
    {
        return BobotKriteria::where('periode_id', $this->periode->id)
            ->with('kriteria')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Kode Kriteria',
            'Nama Kriteria',
            'Sifat',
            'Bobot AHP',
            'Consistency Ratio',
            'Status Konsistensi'
        ];
    }

    public function map($bobot): array
    {
        return [
            $bobot->kriteria->kode_kriteria,
            $bobot->kriteria->nama_kriteria,
            $bobot->kriteria->sifat,
            round($bobot->bobot, 6),
            round($bobot->consistency_ratio, 6),
            $bobot->is_consistent ? 'Konsisten' : 'Tidak Konsisten'
        ];
    }
}

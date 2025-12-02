<?php

namespace App\Exports;

use App\Models\PenerimaAlternatif;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PenerimaExport implements FromCollection, WithHeadings, WithMapping
{
    protected $periode;

    public function __construct($periode)
    {
        $this->periode = $periode;
    }

    public function collection()
    {
        return PenerimaAlternatif::where('periode_id', $this->periode->id)
            ->where('status', 'Diterima')
            ->with(['mahasiswa', 'hasilSaw'])
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Peringkat',
            'NIM',
            'Nama Mahasiswa',
            'Prodi',
            'Nilai Preferensi',
            'Nominal Alternatif',
            'Status',
            'Keterangan'
        ];
    }

    public function map($penerima): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $penerima->hasilSaw->peringkat ?? '-',
            $penerima->mahasiswa->nim ?? '-',
            $penerima->mahasiswa->nama ?? '-',
            $penerima->mahasiswa->prodi ?? '-',
            round($penerima->hasilSaw->nilai_preferensi ?? 0, 6),
            $penerima->nominal_alternatif ? 'Rp ' . number_format($penerima->nominal_alternatif, 0, ',', '.') : '-',
            $penerima->status ?? '-',
            $penerima->keterangan ?? '-'
        ];
    }
}

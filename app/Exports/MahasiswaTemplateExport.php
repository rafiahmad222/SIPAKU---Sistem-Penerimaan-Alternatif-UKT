<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MahasiswaTemplateExport implements FromArray, WithHeadings
{
    public function array(): array
    {
        return [
            ['2301010001', 'John Doe', 'Teknik Informatika', 'john@example.com', '081234567890', 'Jl. Contoh No. 1'],
            ['2301010002', 'Jane Smith', 'Sistem Informasi', 'jane@example.com', '081234567891', 'Jl. Contoh No. 2'],
        ];
    }

    public function headings(): array
    {
        return ['nim', 'nama', 'prodi', 'email', 'no_hp', 'alamat'];
    }
}

<?php

namespace App\Imports;

use App\Models\Mahasiswa;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class MahasiswaImport implements
    ToModel,
    WithHeadingRow,
    WithValidation,
    SkipsEmptyRows,
    SkipsOnFailure,
    WithBatchInserts,
    WithChunkReading
{
    use SkipsFailures;

    public function model(array $row)
    {
        // Skip jika nim kosong
        if (empty($row['nim'])) {
            return null;
        }

        return new Mahasiswa([
            'nim' => trim($row['nim']),
            'nama' => trim($row['nama']),
            'prodi' => trim($row['prodi']),
            'email' => !empty($row['email']) ? trim($row['email']) : null,
            'no_hp' => !empty($row['no_hp']) ? trim($row['no_hp']) : null,
            'alamat' => !empty($row['alamat']) ? trim($row['alamat']) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'nim' => 'required|unique:mahasiswa,nim',
            'nama' => 'required|string',
            'prodi' => 'required|string',
            'email' => 'nullable|email',
        ];
    }

    public function batchSize(): int
    {
        return 100;
    }

    public function chunkSize(): int
    {
        return 100;
    }
}

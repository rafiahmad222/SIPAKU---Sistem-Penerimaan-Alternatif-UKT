<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Kriteria;
use App\Models\SubKriteria;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat user operator
        User::create([
            'name' => 'Operator Kampus',
            'email' => 'operator@kampus.ac.id',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Seed Kriteria
        $this->seedKriteria();
    }

    private function seedKriteria()
    {
        // 1. Pendapatan Orang Tua (Cost)
        $k1 = Kriteria::create([
            'kode_kriteria' => 'C1',
            'nama_kriteria' => 'Pendapatan Orang Tua',
            'sifat' => 'Cost',
            'keterangan' => 'Pendapatan orang tua per bulan',
            'urutan' => 1,
        ]);

        SubKriteria::insert([
            ['kriteria_id' => $k1->id, 'nama_sub' => '> Rp 10.000.000', 'nilai_min' => 10000000, 'nilai_max' => 999999999, 'bobot_sub' => 1, 'keterangan' => 'Sangat Tinggi'],
            ['kriteria_id' => $k1->id, 'nama_sub' => 'Rp 5.000.000 - Rp 10.000.000', 'nilai_min' => 5000000, 'nilai_max' => 10000000, 'bobot_sub' => 2, 'keterangan' => 'Tinggi'],
            ['kriteria_id' => $k1->id, 'nama_sub' => 'Rp 2.500.000 - Rp 5.000.000', 'nilai_min' => 2500000, 'nilai_max' => 5000000, 'bobot_sub' => 3, 'keterangan' => 'Sedang'],
            ['kriteria_id' => $k1->id, 'nama_sub' => 'Rp 1.000.000 - Rp 2.500.000', 'nilai_min' => 1000000, 'nilai_max' => 2500000, 'bobot_sub' => 4, 'keterangan' => 'Rendah'],
            ['kriteria_id' => $k1->id, 'nama_sub' => '< Rp 1.000.000', 'nilai_min' => 0, 'nilai_max' => 1000000, 'bobot_sub' => 5, 'keterangan' => 'Sangat Rendah'],
        ]);

        // 2. Jumlah Tanggungan (Benefit)
        $k2 = Kriteria::create([
            'kode_kriteria' => 'C2',
            'nama_kriteria' => 'Jumlah Tanggungan',
            'sifat' => 'Benefit',
            'keterangan' => 'Jumlah tanggungan orang tua',
            'urutan' => 2,
        ]);

        SubKriteria::insert([
            ['kriteria_id' => $k2->id, 'nama_sub' => '1 orang', 'nilai_min' => 1, 'nilai_max' => 1, 'bobot_sub' => 1, 'keterangan' => 'Sangat Sedikit'],
            ['kriteria_id' => $k2->id, 'nama_sub' => '2 orang', 'nilai_min' => 2, 'nilai_max' => 2, 'bobot_sub' => 2, 'keterangan' => 'Sedikit'],
            ['kriteria_id' => $k2->id, 'nama_sub' => '3 orang', 'nilai_min' => 3, 'nilai_max' => 3, 'bobot_sub' => 3, 'keterangan' => 'Sedang'],
            ['kriteria_id' => $k2->id, 'nama_sub' => '4 orang', 'nilai_min' => 4, 'nilai_max' => 4, 'bobot_sub' => 4, 'keterangan' => 'Banyak'],
            ['kriteria_id' => $k2->id, 'nama_sub' => '>= 5 orang', 'nilai_min' => 5, 'nilai_max' => 99, 'bobot_sub' => 5, 'keterangan' => 'Sangat Banyak'],
        ]);

        // 3. IPK (Benefit)
        $k3 = Kriteria::create([
            'kode_kriteria' => 'C3',
            'nama_kriteria' => 'IPK',
            'sifat' => 'Benefit',
            'keterangan' => 'Indeks Prestasi Kumulatif',
            'urutan' => 3,
        ]);

        SubKriteria::insert([
            ['kriteria_id' => $k3->id, 'nama_sub' => '< 2.00', 'nilai_min' => 0, 'nilai_max' => 2.00, 'bobot_sub' => 1, 'keterangan' => 'Sangat Rendah'],
            ['kriteria_id' => $k3->id, 'nama_sub' => '2.00 - 2.50', 'nilai_min' => 2.00, 'nilai_max' => 2.50, 'bobot_sub' => 2, 'keterangan' => 'Rendah'],
            ['kriteria_id' => $k3->id, 'nama_sub' => '2.51 - 3.00', 'nilai_min' => 2.51, 'nilai_max' => 3.00, 'bobot_sub' => 3, 'keterangan' => 'Sedang'],
            ['kriteria_id' => $k3->id, 'nama_sub' => '3.01 - 3.50', 'nilai_min' => 3.01, 'nilai_max' => 3.50, 'bobot_sub' => 4, 'keterangan' => 'Tinggi'],
            ['kriteria_id' => $k3->id, 'nama_sub' => '> 3.50', 'nilai_min' => 3.51, 'nilai_max' => 4.00, 'bobot_sub' => 5, 'keterangan' => 'Sangat Tinggi'],
        ]);

        // 4. Kepemilikan Beasiswa (Cost)
        $k4 = Kriteria::create([
            'kode_kriteria' => 'C4',
            'nama_kriteria' => 'Kepemilikan Beasiswa',
            'sifat' => 'Cost',
            'keterangan' => 'Status kepemilikan beasiswa',
            'urutan' => 4,
        ]);

        SubKriteria::insert([
            ['kriteria_id' => $k4->id, 'nama_sub' => 'Tidak Ada', 'nilai_min' => 0, 'nilai_max' => 0, 'bobot_sub' => 5, 'keterangan' => 'Tidak memiliki beasiswa'],
            ['kriteria_id' => $k4->id, 'nama_sub' => 'Ada (< Rp 500.000)', 'nilai_min' => 1, 'nilai_max' => 500000, 'bobot_sub' => 4, 'keterangan' => 'Beasiswa kecil'],
            ['kriteria_id' => $k4->id, 'nama_sub' => 'Ada (Rp 500.000 - Rp 1.000.000)', 'nilai_min' => 500000, 'nilai_max' => 1000000, 'bobot_sub' => 3, 'keterangan' => 'Beasiswa sedang'],
            ['kriteria_id' => $k4->id, 'nama_sub' => 'Ada (Rp 1.000.000 - Rp 2.000.000)', 'nilai_min' => 1000000, 'nilai_max' => 2000000, 'bobot_sub' => 2, 'keterangan' => 'Beasiswa besar'],
            ['kriteria_id' => $k4->id, 'nama_sub' => 'Ada (> Rp 2.000.000)', 'nilai_min' => 2000000, 'nilai_max' => 999999999, 'bobot_sub' => 1, 'keterangan' => 'Beasiswa sangat besar'],
        ]);

        // 5. UKT Saat Ini (Cost)
        $k5 = Kriteria::create([
            'kode_kriteria' => 'C5',
            'nama_kriteria' => 'UKT Saat Ini',
            'sifat' => 'Cost',
            'keterangan' => 'Besaran UKT yang dibayar saat ini',
            'urutan' => 5,
        ]);

        SubKriteria::insert([
            ['kriteria_id' => $k5->id, 'nama_sub' => '> Rp 5.000.000', 'nilai_min' => 5000000, 'nilai_max' => 999999999, 'bobot_sub' => 1, 'keterangan' => 'Sangat Tinggi'],
            ['kriteria_id' => $k5->id, 'nama_sub' => 'Rp 3.000.000 - Rp 5.000.000', 'nilai_min' => 3000000, 'nilai_max' => 5000000, 'bobot_sub' => 2, 'keterangan' => 'Tinggi'],
            ['kriteria_id' => $k5->id, 'nama_sub' => 'Rp 2.000.000 - Rp 3.000.000', 'nilai_min' => 2000000, 'nilai_max' => 3000000, 'bobot_sub' => 3, 'keterangan' => 'Sedang'],
            ['kriteria_id' => $k5->id, 'nama_sub' => 'Rp 1.000.000 - Rp 2.000.000', 'nilai_min' => 1000000, 'nilai_max' => 2000000, 'bobot_sub' => 4, 'keterangan' => 'Rendah'],
            ['kriteria_id' => $k5->id, 'nama_sub' => '< Rp 1.000.000', 'nilai_min' => 0, 'nilai_max' => 1000000, 'bobot_sub' => 5, 'keterangan' => 'Sangat Rendah'],
        ]);
    }
}

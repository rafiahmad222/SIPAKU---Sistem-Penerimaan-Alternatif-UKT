<?php

namespace Database\Seeders;

use App\Models\Kriteria;
use App\Models\SubKriteria;
use Illuminate\Database\Seeder;

class SubKriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil semua kriteria
        $kriteria = Kriteria::all();

        foreach ($kriteria as $k) {
            switch ($k->kode_kriteria) {
                case 'C1': // Pendapatan Orang Tua (Cost)
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => '< Rp 2.000.000',
                        'nilai_min' => 0,
                        'nilai_max' => 2000000,
                        'bobot_sub' => 5,
                        'keterangan' => 'Pendapatan sangat rendah',
                    ]);
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => 'Rp 2.000.000 - Rp 5.000.000',
                        'nilai_min' => 2000000,
                        'nilai_max' => 5000000,
                        'bobot_sub' => 4,
                        'keterangan' => 'Pendapatan rendah',
                    ]);
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => 'Rp 5.000.000 - Rp 10.000.000',
                        'nilai_min' => 5000000,
                        'nilai_max' => 10000000,
                        'bobot_sub' => 3,
                        'keterangan' => 'Pendapatan menengah',
                    ]);
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => 'Rp 10.000.000 - Rp 20.000.000',
                        'nilai_min' => 10000000,
                        'nilai_max' => 20000000,
                        'bobot_sub' => 2,
                        'keterangan' => 'Pendapatan tinggi',
                    ]);
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => '> Rp 20.000.000',
                        'nilai_min' => 20000000,
                        'nilai_max' => 999999999,
                        'bobot_sub' => 1,
                        'keterangan' => 'Pendapatan sangat tinggi',
                    ]);
                    break;

                case 'C2': // Jumlah Tanggungan (Benefit)
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => '1 orang',
                        'nilai_min' => 1,
                        'nilai_max' => 1,
                        'bobot_sub' => 1,
                        'keterangan' => 'Tanggungan sangat sedikit',
                    ]);
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => '2 orang',
                        'nilai_min' => 2,
                        'nilai_max' => 2,
                        'bobot_sub' => 2,
                        'keterangan' => 'Tanggungan sedikit',
                    ]);
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => '3 orang',
                        'nilai_min' => 3,
                        'nilai_max' => 3,
                        'bobot_sub' => 3,
                        'keterangan' => 'Tanggungan sedang',
                    ]);
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => '4 orang',
                        'nilai_min' => 4,
                        'nilai_max' => 4,
                        'bobot_sub' => 4,
                        'keterangan' => 'Tanggungan banyak',
                    ]);
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => '≥ 5 orang',
                        'nilai_min' => 5,
                        'nilai_max' => 99,
                        'bobot_sub' => 5,
                        'keterangan' => 'Tanggungan sangat banyak',
                    ]);
                    break;

                case 'C3': // IPK (Benefit)
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => '< 2.50',
                        'nilai_min' => 0,
                        'nilai_max' => 2.50,
                        'bobot_sub' => 1,
                        'keterangan' => 'Prestasi sangat rendah',
                    ]);
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => '2.50 - 2.75',
                        'nilai_min' => 2.50,
                        'nilai_max' => 2.75,
                        'bobot_sub' => 2,
                        'keterangan' => 'Prestasi rendah',
                    ]);
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => '2.75 - 3.00',
                        'nilai_min' => 2.75,
                        'nilai_max' => 3.00,
                        'bobot_sub' => 3,
                        'keterangan' => 'Prestasi cukup',
                    ]);
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => '3.00 - 3.50',
                        'nilai_min' => 3.00,
                        'nilai_max' => 3.50,
                        'bobot_sub' => 4,
                        'keterangan' => 'Prestasi baik',
                    ]);
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => '≥ 3.50',
                        'nilai_min' => 3.50,
                        'nilai_max' => 4.00,
                        'bobot_sub' => 5,
                        'keterangan' => 'Prestasi sangat baik',
                    ]);
                    break;

                case 'C4': // Kepemilikan Beasiswa (Cost)
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => 'Tidak ada',
                        'nilai_min' => 0,
                        'nilai_max' => 0,
                        'bobot_sub' => 5,
                        'keterangan' => 'Tidak memiliki beasiswa',
                    ]);
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => '< Rp 500.000',
                        'nilai_min' => 1,
                        'nilai_max' => 500000,
                        'bobot_sub' => 4,
                        'keterangan' => 'Beasiswa sangat kecil',
                    ]);
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => 'Rp 500.000 - Rp 1.000.000',
                        'nilai_min' => 500000,
                        'nilai_max' => 1000000,
                        'bobot_sub' => 3,
                        'keterangan' => 'Beasiswa kecil',
                    ]);
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => 'Rp 1.000.000 - Rp 2.000.000',
                        'nilai_min' => 1000000,
                        'nilai_max' => 2000000,
                        'bobot_sub' => 2,
                        'keterangan' => 'Beasiswa menengah',
                    ]);
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => '> Rp 2.000.000',
                        'nilai_min' => 2000000,
                        'nilai_max' => 999999999,
                        'bobot_sub' => 1,
                        'keterangan' => 'Beasiswa besar',
                    ]);
                    break;

                case 'C5': // UKT Saat Ini (Cost)
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => 'Golongan I',
                        'nilai_min' => 500000,
                        'nilai_max' => 500000,
                        'bobot_sub' => 6,
                        'keterangan' => 'Rp 500.000',
                    ]);
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => 'Golongan II',
                        'nilai_min' => 1000000,
                        'nilai_max' => 1000000,
                        'bobot_sub' => 5,
                        'keterangan' => 'Rp 1.000.000',
                    ]);
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => 'Golongan III',
                        'nilai_min' => 4500000,
                        'nilai_max' => 4500000,
                        'bobot_sub' => 4,
                        'keterangan' => 'Rp 4.500.000',
                    ]);
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => 'Golongan IV',
                        'nilai_min' => 6000000,
                        'nilai_max' => 6000000,
                        'bobot_sub' => 3,
                        'keterangan' => 'Rp 6.000.000',
                    ]);
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => 'Golongan V',
                        'nilai_min' => 7500000,
                        'nilai_max' => 7500000,
                        'bobot_sub' => 2,
                        'keterangan' => 'Rp 7.500.000',
                    ]);
                    SubKriteria::create([
                        'kriteria_id' => $k->id,
                        'nama_sub' => 'Golongan VI',
                        'nilai_min' => 9000000,
                        'nilai_max' => 9000000,
                        'bobot_sub' => 1,
                        'keterangan' => 'Rp 9.000.000',
                    ]);
                    break;
            }
        }
    }
}

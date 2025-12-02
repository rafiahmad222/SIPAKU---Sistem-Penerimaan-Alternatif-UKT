<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa';

    protected $fillable = [
        'nim',
        'nama',
        'prodi',
        'email',
        'no_hp',
        'alamat'
    ];

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class);
    }

    public function hasilSaw()
    {
        return $this->hasMany(HasilSaw::class);
    }

    public function penerimaAlternatif()
    {
        return $this->hasMany(PenerimaAlternatif::class);
    }
}

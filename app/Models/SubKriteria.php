<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubKriteria extends Model
{
    use HasFactory;

    protected $table = 'sub_kriteria';

    protected $fillable = [
        'kriteria_id',
        'nama_sub',
        'nilai_min',
        'nilai_max',
        'bobot_sub',
        'keterangan'
    ];

    protected $casts = [
        'nilai_min' => 'decimal:2',
        'nilai_max' => 'decimal:2',
    ];

    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class, 'kriteria_id');
    }

    // Helper untuk cek apakah nilai masuk dalam range
    public function isInRange($nilai)
    {
        return $nilai >= $this->nilai_min && $nilai <= $this->nilai_max;
    }
}

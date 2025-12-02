<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Periode extends Model
{
    use HasFactory;

    protected $table = 'periode';

    protected $fillable = [
        'nama_periode',
        'semester',
        'tahun_ajaran',
        'tanggal_mulai',
        'tanggal_selesai',
        'is_active'
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'is_active' => 'boolean',
    ];

    public function pairwiseComparisons()
    {
        return $this->hasMany(PairwiseComparison::class);
    }

    public function bobotKriteria()
    {
        return $this->hasMany(BobotKriteria::class);
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class);
    }

    public function hasilSaw()
    {
        return $this->hasMany(HasilSaw::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}

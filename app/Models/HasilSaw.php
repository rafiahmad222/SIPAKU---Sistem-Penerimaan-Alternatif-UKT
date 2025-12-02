<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilSaw extends Model
{
    use HasFactory;

    protected $table = 'hasil_saw';

    protected $fillable = [
        'mahasiswa_id',
        'periode_id',
        'nilai_preferensi',
        'peringkat'
    ];

    protected $casts = [
        'nilai_preferensi' => 'decimal:6',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }

    public function penerimaAlternatif()
    {
        return $this->hasOne(PenerimaAlternatif::class);
    }
}

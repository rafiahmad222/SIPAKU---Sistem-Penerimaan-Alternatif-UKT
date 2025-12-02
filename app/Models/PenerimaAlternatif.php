<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenerimaAlternatif extends Model
{
    use HasFactory;

    protected $table = 'penerima_alternatif';

    protected $fillable = [
        'mahasiswa_id',
        'periode_id',
        'hasil_saw_id',
        'nominal_alternatif',
        'keterangan',
        'status',
        'is_manual_override',
        'created_by'
    ];

    protected $casts = [
        'nominal_alternatif' => 'decimal:2',
        'is_manual_override' => 'boolean',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }

    public function hasilSaw()
    {
        return $this->belongsTo(HasilSaw::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

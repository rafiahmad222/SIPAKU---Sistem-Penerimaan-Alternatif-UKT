<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BobotKriteria extends Model
{
    use HasFactory;

    protected $table = 'bobot_kriteria';

    protected $fillable = [
        'periode_id',
        'kriteria_id',
        'bobot',
        'consistency_ratio',
        'is_consistent'
    ];

    protected $casts = [
        'bobot' => 'decimal:6',
        'consistency_ratio' => 'decimal:6',
        'is_consistent' => 'boolean',
    ];

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }

    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class);
    }
}

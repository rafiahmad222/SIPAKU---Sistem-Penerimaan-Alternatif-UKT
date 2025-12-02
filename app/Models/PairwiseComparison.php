<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PairwiseComparison extends Model
{
    use HasFactory;

    protected $table = 'pairwise_comparisons';

    protected $fillable = [
        'periode_id',
        'kriteria_1_id',
        'kriteria_2_id',
        'nilai_perbandingan',
        'created_by'
    ];

    protected $casts = [
        'nilai_perbandingan' => 'decimal:4',
    ];

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }

    public function kriteria1()
    {
        return $this->belongsTo(Kriteria::class, 'kriteria_1_id');
    }

    public function kriteria2()
    {
        return $this->belongsTo(Kriteria::class, 'kriteria_2_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

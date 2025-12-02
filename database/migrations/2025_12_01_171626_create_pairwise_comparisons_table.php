<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pairwise_comparisons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periode')->onDelete('cascade');
            $table->foreignId('kriteria_1_id')->constrained('kriteria')->onDelete('cascade');
            $table->foreignId('kriteria_2_id')->constrained('kriteria')->onDelete('cascade');
            $table->decimal('nilai_perbandingan', 8, 4); // Nilai 1-9 atau pecahan
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pairwise_comparisons');
    }
};

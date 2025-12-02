<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bobot_kriteria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periode')->onDelete('cascade');
            $table->foreignId('kriteria_id')->constrained('kriteria')->onDelete('cascade');
            $table->decimal('bobot', 8, 6); // Hasil perhitungan AHP
            $table->decimal('consistency_ratio', 8, 6)->nullable(); // CR
            $table->boolean('is_consistent')->default(true); // CR <= 0.1
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bobot_kriteria');
    }
};

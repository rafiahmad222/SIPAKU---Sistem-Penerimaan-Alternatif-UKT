<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penerima_alternatif', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->onDelete('cascade');
            $table->foreignId('periode_id')->constrained('periode')->onDelete('cascade');
            $table->foreignId('hasil_saw_id')->constrained('hasil_saw')->onDelete('cascade');
            $table->decimal('nominal_alternatif', 15, 2)->nullable();
            $table->text('keterangan')->nullable();
            $table->enum('status', ['Diterima', 'Ditolak', 'Pending'])->default('Diterima');
            $table->boolean('is_manual_override')->default(false);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penerima_alternatif');
    }
};

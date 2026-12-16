<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_kualitas_udara', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stasiun_id')
                  ->constrained('stasiun_pantau')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();
            $table->unsignedInteger('nilai_ispu');
            $table->decimal('pm25', 6, 2);
            $table->enum('kategori', ['Baik', 'Sedang', 'Tidak Sehat', 'Berbahaya']);
            $table->dateTime('waktu_catat')->useCurrent()->index();
            $table->timestamps();

            $table->foreign('kategori')
                  ->references('kategori_udara')
                  ->on('rekomendasi_mitigasi')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_kualitas_udara');
    }
};
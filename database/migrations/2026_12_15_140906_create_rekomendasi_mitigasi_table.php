<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekomendasi_mitigasi', function (Blueprint $table) {
            $table->id();
            $table->enum('kategori_udara', ['Baik', 'Sedang', 'Tidak Sehat', 'Berbahaya'])->unique();
            $table->text('saran_kesehatan');
            $table->text('tindakan_pencegahan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekomendasi_mitigasi');
    }
};
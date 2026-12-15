<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verifikasi_alert', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laporan_id')
                  ->unique()
                  ->constrained('laporan_bencana')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();
            $table->foreignId('petugas_id')
                  ->constrained('users')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
            $table->enum('level_siaga', ['Waspada', 'Siaga', 'Awas']);
            $table->text('pesan_peringatan');
            $table->timestamp('waktu_terbit')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verifikasi_alert');
    }
};
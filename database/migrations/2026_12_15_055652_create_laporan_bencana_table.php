<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_bencana', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();
            $table->foreignId('wilayah_id')
                  ->constrained('wilayah')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
            $table->enum('jenis_bencana', ['Banjir', 'Longsor', 'Kebakaran', 'Cuaca Ekstrem']);
            $table->text('deskripsi');
            $table->string('foto_bukti', 255)->nullable();
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->enum('status_validasi', ['Menunggu', 'Terverifikasi', 'Ditolak'])
                  ->default('Menunggu')
                  ->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_bencana');
    }
};
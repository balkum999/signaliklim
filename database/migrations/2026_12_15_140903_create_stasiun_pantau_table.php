<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stasiun_pantau', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wilayah_id')
                  ->constrained('wilayah')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
            $table->string('nama_stasiun', 120);
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stasiun_pantau');
    }
};
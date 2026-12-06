<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ruang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id') // kolom relasi ke tabel kategori
                ->constrained('kategori')
                ->cascadeOnDelete();
            $table->string('nama_ruang', 150);
            $table->string('lokasi', 100);
            $table->unsignedInteger('kapasitas');
            $table->string('fasilitas', 150);
            $table->unsignedInteger('sisa_sesi')->default(0);
            $table->string('foto')->nullable(); // nama file foto ruang
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ruang');
    }
};
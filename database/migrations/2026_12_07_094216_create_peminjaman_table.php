<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id') // siapa yang meminjam
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('ruang_id') // ruang yang dipinjam
                ->constrained('ruang')
                ->cascadeOnDelete();
            $table->string('nama_kegiatan', 150);
            $table->date('tanggal_pakai');
            $table->string('jam_mulai', 5); // format JJ:MM, contoh 08:00
            $table->string('jam_selesai', 5);
            $table->enum('status', ['menunggu', 'dipakai', 'selesai', 'ditolak'])
                ->default('menunggu');
            $table->boolean('dibuat_oleh_admin')->default(false); // true = input manual admin
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
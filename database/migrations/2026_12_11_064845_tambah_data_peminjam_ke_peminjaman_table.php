<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration 
{
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->string('prodi', 100)->nullable()->after('nama_kegiatan');
            $table->string('nim', 30)->nullable()->after('prodi');
            $table->string('no_whatsapp', 20)->nullable()->after('nim');
            $table->string('penyelenggara', 100)->nullable()->after('no_whatsapp');
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropColumn([
                'prodi',
                'nim',
                'no_whatsapp',
                'penyelenggara'
            ]);
        });
    }
};
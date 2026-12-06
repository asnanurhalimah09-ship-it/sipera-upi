<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan penting: kategori harus ada sebelum ruang
        $this->call([
            KategoriSeeder::class,
            RuangSeeder::class,
        ]);
    }
}
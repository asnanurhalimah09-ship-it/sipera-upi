<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Ruang;
use Illuminate\Database\Seeder;

class RuangSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Data manual: ruangan kampus UPI dari dokumen konsep SIPERA-UPI
        $aula = Kategori::where('nama_kategori', 'Aula')->first();
        $kelas = Kategori::where('nama_kategori', 'Kelas')->first();
        $terbuka = Kategori::where('nama_kategori', 'Area Terbuka')->first();
        $rapat = Kategori::where('nama_kategori', 'Ruang Rapat')->first();

        Ruang::create([
            'kategori_id' => $aula->id,
            'nama_ruang' => 'Aula Barat (Albar)',
            'lokasi' => 'Kampus UPI',
            'kapasitas' => 500,
            'fasilitas' => 'AC, Panggung, Sound System, Proyektor',
            'sisa_sesi' => 3,
            'foto' => 'course/1.png',
        ]);

        Ruang::create([
            'kategori_id' => $aula->id,
            'nama_ruang' => 'Auditorium',
            'lokasi' => 'Kampus UPI',
            'kapasitas' => 300,
            'fasilitas' => 'AC, Kursi Teater, Sound System, Proyektor',
            'sisa_sesi' => 2,
            'foto' => 'course/2.png',
        ]);

        Ruang::create([
            'kategori_id' => $kelas->id,
            'nama_ruang' => 'Smart Class Room',
            'lokasi' => 'Kampus UPI',
            'kapasitas' => 40,
            'fasilitas' => 'AC, Smart TV, Wi-Fi',
            'sisa_sesi' => 4,
            'foto' => 'course/3.png',
        ]);

        Ruang::create([
            'kategori_id' => $terbuka->id,
            'nama_ruang' => 'Barjad (depan Normal School)',
            'lokasi' => 'Kampus UPI',
            'kapasitas' => 300,
            'fasilitas' => 'Area terbuka, Stop Kontak',
            'sisa_sesi' => 0,
            'foto' => 'course/4.png',
        ]);

        Ruang::create([
            'kategori_id' => $rapat->id,
            'nama_ruang' => 'Ruang Gedung Lantai 5',
            'lokasi' => 'Gedung Lantai 5',
            'kapasitas' => 30,
            'fasilitas' => 'AC, Meja Rapat, Proyektor',
            'sisa_sesi' => 2,
            'foto' => 'course/5.png',
        ]);

        // 2) Data dummy: 10 ruang acak dibuat oleh RuangFactory
        Ruang::factory()->count(10)->create();
    }
}

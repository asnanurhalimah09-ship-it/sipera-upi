<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Ruang;
use Illuminate\Database\Seeder;

class RuangSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Data manual: ruangan kampus UPI 
        $aula = Kategori::where('nama_kategori', 'Aula')->first();
        $kelas = Kategori::where('nama_kategori', 'Kelas')->first();
        $terbuka = Kategori::where('nama_kategori', 'Area Terbuka')->first();
        $rapat = Kategori::where('nama_kategori', 'Ruang Rapat')->first();

        Ruang::create([
            'kategori_id' => $aula->id,
            'nama_ruang' => 'Aula Barat (Albar)',
            'lokasi' => 'Kampus UPI',
            'kapasitas' => 600,
            'fasilitas' => 'AC, Videotron, Panggung, Sound System, Proyektor',
            'sisa_sesi' => 1,
            'foto' => 'course/1.png',
        ]);

        Ruang::create([
            'kategori_id' => $aula->id,
            'nama_ruang' => 'Auditorium',
            'lokasi' => 'Gedung lantai 4',
            'kapasitas' => 100,
            'fasilitas' => 'AC, Sound System, Proyektor',
            'sisa_sesi' => 1,
            'foto' => 'course/2.png',
        ]);

        Ruang::create([
            'kategori_id' => $rapat->id,
            'nama_ruang' => 'Smart Class Room',
            'lokasi' => 'Gedung lantai 4',
            'kapasitas' => 150,
            'fasilitas' => 'AC, Videotron, Meja dan Kursi Rapat, Smart TV',
            'sisa_sesi' => 1,
            'foto' => 'course/3.png',
        ]);

        Ruang::create([
            'kategori_id' => $terbuka->id,
            'nama_ruang' => 'Taman Theater Normal School',
            'lokasi' => 'Kampus UPI',
            'kapasitas' => 400,
            'fasilitas' => 'Area terbuka, Stop Kontak',
            'sisa_sesi' => 0,
            'foto' => 'course/4.png',
        ]);

        Ruang::create([
            'kategori_id' => $rapat->id,
            'nama_ruang' => 'Meeting Room Lt 2',
            'lokasi' => 'Gedung Lantai 4',
            'kapasitas' => 30,
            'fasilitas' => 'AC, Videotron, Meja Rapat, Proyektor',
            'sisa_sesi' => 1,
            'foto' => 'course/5.png',
        ]);

        Ruang::create([
            'kategori_id' => $kelas->id,
            'nama_ruang' => 'Ruang 9 Lt 4',
            'lokasi' => 'Kampus UPI, Lantai 4',
            'kapasitas' => 40,
            'fasilitas' => 'AC, SmartTV, Proyektor, Papan Tulis',
            'sisa_sesi' => 1,
            'foto' => 'course/6.png',
        ]);

        Ruang::create([
            'kategori_id' => $kelas->id,
            'nama_ruang' => 'Ruang 7 Lt 4',
            'lokasi' => 'Kampus UPI, Lantai 4',
            'kapasitas' => 40,
            'fasilitas' => 'AC, Proyektor, Papan Tulis',
            'sisa_sesi' => 1,
            'foto' => 'course/7.png',
        ]);

    }
}

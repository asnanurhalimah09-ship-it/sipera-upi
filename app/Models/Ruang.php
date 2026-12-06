<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ruang extends Model
{
    use HasFactory;

    protected $table = 'ruang';

    protected $fillable = [
        'kategori_id',
        'nama_ruang',
        'lokasi',
        'kapasitas',
        'fasilitas',
        'sisa_sesi',
        'foto',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    // Alamat foto ruang: dipanggil sebagai $ruang->foto_url
    public function getFotoUrlAttribute(): string
    {
        if (!$this->foto) {
            return asset('assetsUser/img/course/1.png'); // gambar bawaan
        }

        return str_starts_with($this->foto, 'course/')
            ? asset('assetsUser/img/' . $this->foto) // aset template
            : asset('storage/' . $this->foto); // hasil upload
    }
}
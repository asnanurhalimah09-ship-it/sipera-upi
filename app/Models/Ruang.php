<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ruang extends Model
{

    use HasFactory; // agar model dapat memakai RuangFactory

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

    // Setiap ruang dimiliki oleh satu kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}
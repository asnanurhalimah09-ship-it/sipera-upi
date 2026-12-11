<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keranjang extends Model
{
    // Nama tabel ditulis manual karena Laravel akan menebak "keranjangs"
    protected $table = 'keranjang';

    protected $fillable = ['user_id', 'ruang_id'];

    // Setiap baris keranjang dimiliki oleh satu peminjam
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Setiap baris keranjang berisi satu ruang
    public function ruang()
    {
        return $this->belongsTo(Ruang::class);
    }
}

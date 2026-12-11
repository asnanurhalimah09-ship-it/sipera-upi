<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    //Nama tabel ditulis manual karena Laravel akan menebak "peminjamen"
    protected $table = 'peminjaman';

    protected $fillable = [
        'user_id',
        'ruang_id',
        'nama_kegiatan',
        'prodi',
        'nim',
        'no_whatsapp',
        'penyelenggara',
        'tanggal_pakai',
        'jam_mulai',
        'jam_selesai',
        'status',
        'dibuat_oleh_admin',
    ];

    // Setiap peminjaman dimiliki oleh satu peminjam
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Setiap peminjaman untuk satu ruang
    public function ruang()
    {
        return $this->belongsTo(Ruang::class);
    }

    // Label status: dipanggil sebagai $peminjaman->status_label
    public function getStatusLabelAttribute(): string
    {
        if ($this->status == 'menunggu') {
            return 'Menunggu';
        }

        // Terlambat = masih dipakai padahal tanggal pakai sudah lewat
        if ($this->status == 'dipakai' && $this->tanggal_pakai < date('Y-m-d')) {
            return 'Terlambat';
        }
        if ($this->status == 'dipakai') {
            return 'Dipakai';
        }

        if ($this->status == 'selesai') {
            return 'Selesai';
        }

        if ($this->status == 'terlambat') {
            return 'Terlambat';
        }

        return 'Ditolak';
    }

    // Warna badge SB Admin: dipanggil sebagai $peminjaman->status_kelas
    public function getStatusKelasAttribute(): string
    {
        if ($this->status_label == 'Menunggu') {
            return 'pending';
        }

        if ($this->status_label == 'Dipakai' || $this->status_label == 'Selesai') {
            return 'success';
        }

        return 'failed'; // Terlambat dan Ditolak
    }
}

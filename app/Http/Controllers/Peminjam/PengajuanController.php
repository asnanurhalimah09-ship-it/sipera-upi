<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
class PengajuanController extends Controller
{
    // Riwayat Saya: semua pengajuan milik peminjam yang login, terbaru di atas
    public function index()
    {
        $peminjaman = Peminjaman::with('ruang')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('peminjam.riwayat', compact('peminjaman'));
    }

    // CHECKOUT: mengajukan semua ruang yang ada di Ruang Pilihan
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kegiatan' => 'required|string|max:150',
            'prodi' => 'required|string|max:100',
            'nim' => 'required|string|max:30',
            'no_whatsapp' => 'required|regex:/^[0-9]+$/|max:20',
            'penyelenggara' => 'nullable|string|max:100',
            'tanggal_pakai' => 'required',
            'jam_mulai' => 'required|string|max:5',
            'jam_selesai' => 'required|string|max:5',
        ], [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'min' => ':attribute minimal :min.',
            'regex' => ':attribute hanya boleh berisi angka.',
            'max' => ':attribute melebihi batas yang diizinkan.',
        ], [
            'nama_kegiatan' => 'Nama kegiatan',
            'prodi' => 'Program studi',
            'nim' => 'NIM / NIP',
            'no_whatsapp' => 'Nomor WhatsApp',
            'penyelenggara' => 'Penyelenggara',
            'tanggal_pakai' => 'Tanggal pakai',
            'jam_mulai' => 'Jam mulai',
            'jam_selesai' => 'Jam selesai',
        ]);

        $keranjang = Keranjang::with('ruang')->where('user_id', Auth::id())->get();

        // Ruang Pilihan tidak boleh kosong
        if ($keranjang->count() == 0) {
            return redirect()->route('peminjam.keranjang.index')
                ->with('error', 'Ruang Pilihan masih kosong. Pilih ruang terlebih dahulu.');
        }

        // Cek ulang sisa sesi (bisa saja sudah habis dipakai peminjam lain)
        foreach ($keranjang as $item) {
            if ($item->ruang->sisa_sesi < 1) {
                return redirect()->route('peminjam.keranjang.index')
                    ->with('error', 'Sisa sesi ' . $item->ruang->nama_ruang . ' sudah habis. Hapus dari Ruang Pilihan.');
            }
        }

        foreach ($keranjang as $item) {
            // 1) Simpan pengajuan dengan status awal "menunggu"
            Peminjaman::create([
                'user_id' => Auth::id(),
                'ruang_id' => $item->ruang_id,
                'nama_kegiatan' => $data['nama_kegiatan'],
                'prodi' => $data['prodi'],
                'nim' => $data['nim'],
                'no_whatsapp' => $data['no_whatsapp'],
                'penyelenggara' => $data['penyelenggara'] ?? null,
                'tanggal_pakai' => $data['tanggal_pakai'],
                'jam_mulai' => $data['jam_mulai'],
                'jam_selesai' => $data['jam_selesai'],
                'status' => 'menunggu',
            ]);

            // 2) Stok (sisa sesi) ruang berkurang saat checkout
            $item->ruang->update(['sisa_sesi' => $item->ruang->sisa_sesi - 1]);

            // 3) Hapus ruang dari Ruang Pilihan
            $item->delete();
        }

        return redirect()->route('peminjam.pengajuan.index')
            ->with('success', 'Pengajuan berhasil dikirim. Tunggu persetujuan admin.');
    }
}
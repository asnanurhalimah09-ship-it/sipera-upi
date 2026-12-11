<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Ruang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KeranjangController extends Controller
{
    // Menampilkan Ruang Pilihan milik peminjam yang sedang login
    public function index()
    {
        $keranjang = Keranjang::with('ruang')->where('user_id', Auth::id())->get();
        
        return view('peminjam.keranjang', compact('keranjang'));
    }

    // Menambah satu ruang ke Ruang Pilihan (tombol "Pilih Ruang")
    public function store(Request $request)
    {
        $data = $request->validate([
            'ruang_id' => 'required|exists:ruang,id',
        ], [
            'required' => ':attribute wajib dipilih.',
            'exists' => 'Ruang yang dipilih tidak valid.',
        ], [
            'ruang_id' => 'Ruang',
        ]);

        $ruang = Ruang::find($data['ruang_id']);
        
        // Aturan 1: ruang harus masih punya sisa sesi
        if ($ruang->sisa_sesi < 1) {
            return redirect()->route('user.daftar-ruang')
                ->with('error', 'Sisa sesi ' . $ruang->nama_ruang . ' sudah habis.');
        }

        // Aturan 2: ruang yang sama tidak boleh dipilih dua kali
        $sudahDipilih = Keranjang::where('user_id', Auth::id())
            ->where('ruang_id', $ruang->id)
            ->count();
        if ($sudahDipilih > 0) {
            return redirect()->route('peminjam.keranjang.index')
                ->with('error', $ruang->nama_ruang . ' sudah ada di Ruang Pilihan.');
        }
        
        Keranjang::create([
            'user_id' => Auth::id(),
            'ruang_id' => $ruang->id,
        ]);

        return redirect()->route('peminjam.keranjang.index')
            ->with('success', $ruang->nama_ruang . ' ditambahkan ke Ruang Pilihan.');
    }

    // Menghapus satu ruang dari Ruang Pilihan
    public function destroy(Keranjang $keranjang)
    {
        // Peminjam hanya boleh menghapus Ruang Pilihan miliknya sendiri
        if ($keranjang->user_id != Auth::id()) {
            abort(403, 'Ruang Pilihan ini bukan milik Anda.');
        }

        $keranjang->delete();

        return redirect()->route('peminjam.keranjang.index')
            ->with('success', 'Ruang dihapus dari Ruang Pilihan.');
    }
}

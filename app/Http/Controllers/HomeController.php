<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Ruang;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function beranda()
    {
        $totalRuang = Ruang::count();
        $ruangTersedia = Ruang::where('sisa_sesi', '>', 0)->count();
        $totalKategori = Kategori::count();

        return view('user.home', compact('totalRuang', 'ruangTersedia', 'totalKategori'));
    }

    public function daftarRuang(Request $request)
    {
        // Ruang terbaru tampil paling atas, bisa dicari berdasarkan nama ruang
        $ruang = Ruang::with('kategori')
            ->when($request->q, fn($query, $cari) => $query->where('nama_ruang', 'like', "%{$cari}%"))
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('user.ruang.katalog', compact('ruang'));
    }
}
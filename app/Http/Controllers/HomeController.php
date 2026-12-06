<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Ruang;

class HomeController extends Controller
{
    public function beranda()
    {
        $totalRuang = Ruang::count();
        $ruangTersedia = Ruang::where('sisa_sesi', '>', 0)->count();
        $totalKategori = Kategori::count();

        return view('user.home', compact('totalRuang', 'ruangTersedia', 'totalKategori'));
    }

    public function daftarRuang()
    {
        // Ruang terbaru tampil paling atas
        $ruang = Ruang::with('kategori')->latest()->get();
        
        return view('user.ruang.katalog', compact('ruang'));
    }
}
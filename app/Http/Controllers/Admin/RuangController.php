<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ruang;

class RuangController extends Controller
{
    public function index()
    {
        // Ambil semua ruang beserta kategorinya, urut berdasarkan nama ruang
        $ruang = Ruang::with('kategori')->orderBy('nama_ruang')->get();
        
        return view('admin.data-ruang', compact('ruang'));
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Ruang;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRuang = Ruang::count();
        $ruangTersedia = Ruang::where('sisa_sesi', '>', 0)->count();
        $pengajuanMenunggu = Peminjaman::where('status', 'menunggu')->count();
        $sedangDipakai = Peminjaman::where('status', 'dipakai')->count();

        // 5 pengajuan terbaru untuk tabel di dashboard
        $terbaru = Peminjaman::with(['user', 'ruang'])->latest()->take(5)->get();
       
        return view('admin.dashboard', compact(
            'totalRuang',
            'ruangTersedia',
            'pengajuanMenunggu',
            'sedangDipakai',
            'terbaru'
        ));
    }
}
<?php
 
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Ruang;
 
class DashboardController extends Controller
{
    public function index()
    {
        $totalRuang    = Ruang::count();
        $ruangTersedia = Ruang::where('sisa_sesi', '>', 0)->count();
        $ruangPenuh    = Ruang::where('sisa_sesi', 0)->count();
        $totalKategori = Kategori::count();
 
        return view('admin.dashboard', compact(
            'totalRuang', 'ruangTersedia', 'ruangPenuh', 'totalKategori'
        ));
    }
}

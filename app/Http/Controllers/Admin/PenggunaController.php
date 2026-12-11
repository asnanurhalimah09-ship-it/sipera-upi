<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class PenggunaController extends Controller
{
    public function index()
    {
        // Semua akun yang terdaftar, terbaru di atas
        $pengguna = User::latest()->get();

        return view('admin.pengguna.index', compact('pengguna'));
    }
}

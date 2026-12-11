<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Ruang;
use App\Models\User;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    // READ: halaman transaksi (semua peminjaman) + cari kegiatan + filter status
    public function index(Request $request)
    {
        $peminjaman = Peminjaman::with(['user', 'ruang'])
            ->when($request->q, fn($query, $cari) => $query->where('nama_kegiatan', 'like', "%{$cari}%"))
            ->when($request->status, fn($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    // CREATE (form): input manual untuk peminjam yang dibantu admin
    public function create()
    {
        $pengguna = User::where('role', 'user')->orderBy('name')->get();
        $ruang = Ruang::where('sisa_sesi', '>', 0)->orderBy('nama_ruang')->get();

        return view('admin.peminjaman.create', compact('pengguna', 'ruang'));
    }

    // CREATE (simpan)
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'ruang_id' => 'required|exists:ruang,id',
            'nama_kegiatan' => 'required|string|max:150',
            'tanggal_pakai' => 'required',
            'jam_mulai' => 'required|string|max:5',
            'jam_selesai' => 'required|string|max:5',
        ], [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max' => ':attribute melebihi batas yang diizinkan.',
            'exists' => ':attribute yang dipilih tidak valid.',
        ], [
            'user_id' => 'Peminjam',
            'ruang_id' => 'Ruang',
            'nama_kegiatan' => 'Nama kegiatan',
            'tanggal_pakai' => 'Tanggal pakai',
            'jam_mulai' => 'Jam mulai',
            'jam_selesai' => 'Jam selesai',
        ]);

        $ruang = Ruang::find($data['ruang_id']);
        if ($ruang->sisa_sesi < 1) {
            return redirect()->route('admin.peminjaman.create')
                ->with('error', 'Sisa sesi ' . $ruang->nama_ruang . ' sudah habis.');
        }

        // Input manual oleh admin langsung disetujui (status dipakai)
        $data['status'] = 'dipakai';
        $data['dibuat_oleh_admin'] = true;

        Peminjaman::create($data);

        // Stok (sisa sesi) ruang berkurang
        $ruang->update(['sisa_sesi' => $ruang->sisa_sesi - 1]);

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Peminjaman manual berhasil disimpan.');
    }

    // READ (detail)
    public function show(Peminjaman $peminjaman)
    {
        return view('admin.peminjaman.show', compact('peminjaman'));
    }
    // UPDATE (form): memproses status peminjaman
    public function edit(Peminjaman $peminjaman)
    {
        return view('admin.peminjaman.edit', compact('peminjaman'));
    }


    // UPDATE (simpan)
    public function update(Request $request, Peminjaman $peminjaman)
    {
        $data = $request->validate([
            'status' => 'required|in:menunggu,dipakai,ditolak,selesai,terlambat',
        ], [
            'required' => ':attribute wajib dipilih.',
            'in' => ':attribute yang dipilih tidak valid.',
        ], [
            'status' => 'Status',
        ]);

        // Peminjaman yang sudah berakhir tidak boleh diubah lagi
        if (in_array($peminjaman->status, ['selesai', 'ditolak'])) {
            return redirect()->route('admin.peminjaman.index')
                ->with('error', 'Peminjaman yang sudah selesai atau ditolak tidak bisa diubah lagi.');
        }

        // Simpan perubahan status
        $peminjaman->update($data);

        // Sisa sesi ruang kembali saat peminjaman berakhir
        if (in_array($peminjaman->status, ['selesai', 'ditolak'])) {
            $ruang = $peminjaman->ruang;
            $ruang->update([
                'sisa_sesi' => $ruang->sisa_sesi + 1
            ]);
        }

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Status peminjaman berhasil diperbarui.');
    }


    // DELETE
    public function destroy(Peminjaman $peminjaman)
    {
        // Jika peminjaman masih aktif, sisa sesi ruang dikembalikan dulu
        if (in_array($peminjaman->status, ['menunggu', 'dipakai'])) {
            $ruang = $peminjaman->ruang;
            $ruang->update(['sisa_sesi' => $ruang->sisa_sesi + 1]);
        }

        $peminjaman->delete();

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }
}
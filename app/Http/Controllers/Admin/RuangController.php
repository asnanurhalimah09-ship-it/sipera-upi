<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Ruang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RuangController extends Controller
{
    public function index(Request $request)
    {
        $ruang = Ruang::with('kategori')
            ->when($request->q, fn($query, $cari) => $query->where('nama_ruang', 'like', "%{$cari}%"))
            ->orderBy('nama_ruang')
            ->paginate(5)
            ->withQueryString();

        return view('admin.data-ruang', compact('ruang'));
    }

    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
        $ruang = new Ruang();

        return view('admin.ruang.create', compact('kategori', 'ruang'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto', 'public');
        }

        Ruang::create($data);

        return redirect()->route('admin.ruang.index')
            ->with('success', 'Ruang berhasil ditambahkan.');
    }

    public function show(Ruang $ruang)
    {
        return view('admin.ruang.show', compact('ruang'));
    }

    public function edit(Ruang $ruang)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('admin.ruang.edit', compact('ruang', 'kategori'));
    }

    public function update(Request $request, Ruang $ruang)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('foto')) {
            $this->hapusFoto($ruang);   // buang file lama
            $data['foto'] = $request->file('foto')->store('foto', 'public');
        }

        $ruang->update($data);

        return redirect()->route('admin.ruang.index')
            ->with('success', 'Data ruang berhasil diperbarui.');
    }

    public function destroy(Ruang $ruang)
    {
        $this->hapusFoto($ruang);
        $ruang->delete();

        return redirect()->route('admin.ruang.index')
            ->with('success', 'Ruang "' . $ruang->nama_ruang . '" berhasil dihapus.');
    }

    /**
     * Aturan validasi yang dipakai bersama oleh store() dan update().
     */
    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'nama_ruang' => 'required|string|max:150',
            'lokasi' => 'required|string|max:100',
            'fasilitas' => 'required|string|max:150',
            'kapasitas' => 'required|integer|min:1',
            'sisa_sesi' => 'required|in:0,1',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'integer' => ':attribute harus berupa angka bulat.',
            'max' => ':attribute melebihi batas yang diizinkan.',
            'min' => ':attribute kurang dari batas yang diizinkan.',
            'in' => ':attribute tidak valid.',
            'exists' => 'Kategori yang dipilih tidak valid.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat JPG atau PNG.',
        ], [
            'kategori_id' => 'Kategori',
            'nama_ruang' => 'Nama ruang',
            'lokasi' => 'Lokasi',
            'fasilitas' => 'Fasilitas',
            'kapasitas' => 'Kapasitas',
            'sisa_sesi' => 'Status ketersediaan',
            'foto' => 'Foto',
        ]);

        // File foto diproses terpisah (lihat store dan update)
        unset($data['foto']);

        return $data;
    }

    private function hapusFoto(Ruang $ruang): void
    {
        // Hanya hapus file hasil upload, jangan hapus aset template (course/...)
        if ($ruang->foto && !str_starts_with($ruang->foto, 'course/')) {
            Storage::disk('public')->delete($ruang->foto);
        }
    }
}
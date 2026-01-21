<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // menampilkan daftar kategori
        $kategoris = Kategori::latest()->get();
        return view('kategoris.index', compact('kategoris'));
    }

    // form tambah kategori
    public function create()
    {
        return view('kategoris.create');
    }

    // menyimpan kategori baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategoris,nama_kategori'
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi',
            'nama_kategori.unique' => 'Nama kategori sudah ada',
            'nama_kategori.max' => 'Nama kategori maksimal 100 karakter'
        ]);

        try {
            Kategori::create([
                'nama_kategori' => $request->nama_kategori
            ]);

            return redirect()->route('kategoris.index')
                ->with('success', 'Kategori berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menambahkan kategori: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    // tampilkan form edit
    public function edit(Kategori $kategori)
    {
        return view('kategoris.edit', compact('kategori'));
    }

    // update kategori
    public function update(Request $request, Kategori $kategori)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategoris,nama_kategori,' . $kategori->id
        ]);

        try {
            $kategori->update([
                'nama_kategori' => $request->nama_kategori
            ]);

            return redirect()->route('kategoris.index')
                ->with('success', 'Kategori berhasil diupdate!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal mengupdate kategori: ' . $e->getMessage());
        }
    }

    // Hapus kategori
    public function destroy(Kategori $kategori)
    {
        // cek apakah masih memiliki produk
        try {
            if ($kategori->produks()->count() > 0) {
                return redirect()->back()
                    ->with('error', 'Kategori sudah memiliki produk');
            }

            $kategori->delete();
            return redirect()->route('kategoris.index')
                ->with('success', 'Kategori berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus kategori: ' . $e->getMessage());
        }
    }
}

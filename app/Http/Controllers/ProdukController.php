<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // tampilan daftar produk
        $produks = Produk::with('kategori')->latest()->get();
        return view('produks.index', compact('produks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $kategoris = Kategori::all();
        return view('produks.create', compact('kategoris'));
    }

    /**
     * simpan data produk
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:200',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'kategori_id' => 'required|exists:kategoris,id',
            'gambar_produk' => 'nullable|image|mimes:jpeg,jpg,png|max:2048'
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi',
            'harga.required' => 'Harga wajib diisi',
            'harga.numeric' => 'Harga harus berupa angka',
            'stok.required' => 'Stok wajib diisi',
            'stok.integer' => 'Stok harus berupa angka bulat',
            'kategori_id.required' => 'Kategori wajib dipilih',
            'kategori_id.exists' => 'Kategori tidak valid',
            'gambar_produk.image' => 'File harus berupa gambar',
            'gambar_produk.mimes' => 'Format gambar harus jpeg, jpg, atau png',
            'gambar_produk.max' => 'Ukuran gambar maksimal 2MB'
        ]);

        try {
            $data = $request->only(['nama_produk', 'harga', 'stok', 'kategori_id']);

            // Upload gambar jika ada
            if ($request->hasFile('gambar_produk')) {
                $gambar = $request->file('gambar_produk');
                $namaGambar = time() . '_' . $gambar->getClientOriginalName();
                $path = $gambar->storeAs('produk', $namaGambar, 'public');
                $data['gambar_produk'] = $path;
            }

            Produk::create($data);

            return redirect()->route('produks.index')
                ->with('success', 'Produk berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menambahkan produk: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produk $produk)
    {
        $kategoris = Kategori::all();
        return view('produks.edit', compact('produk', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:200',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'kategori_id' => 'required|exists:kategoris,id',
            'gambar_produk' => 'nullable|image|mimes:jpeg,jpg,png|max:2048'
        ]);

        try {
            $data = $request->only(['nama_produk', 'harga', 'stok', 'kategori_id']);

            // Upload gambar baru jika ada
            if ($request->hasFile('gambar_produk')) {
                // Hapus gambar lama jika ada
                if ($produk->gambar_produk) {
                    Storage::disk('public')->delete($produk->gambar_produk);
                }

                $gambar = $request->file('gambar_produk');
                $namaGambar = time() . '_' . $gambar->getClientOriginalName();
                $path = $gambar->storeAs('produk', $namaGambar, 'public');
                $data['gambar_produk'] = $path;
            }

            $produk->update($data);

            return redirect()->route('produks.index')
                ->with('success', 'Produk berhasil diupdate!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal mengupdate produk: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produk $produk)
    {
        try {
            // Cek apakah produk masih memiliki transaksi
            if ($produk->transaksis()->count() > 0) {
                return redirect()->back()
                    ->with('error', 'Produk tidak dapat dihapus karena masih memiliki riwayat transaksi!');
            }

            // Hapus gambar jika ada
            if ($produk->gambar_produk) {
                Storage::disk('public')->delete($produk->gambar_produk);
            }

            $produk->delete();

            return redirect()->route('produks.index')
                ->with('success', 'Produk berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus produk: ' . $e->getMessage());
        }
    }
}

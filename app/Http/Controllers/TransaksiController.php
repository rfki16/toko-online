<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;


class TransaksiController extends Controller
{
    // tampilkan riwayat
    public function index()
    {
        $transaksis = Transaksi::with('produk.kategori')
            ->orderBy('tanggal_transaksi', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('transaksis.index', compact('transaksis'));
    }

    // Menampilkan form transaksi baru
    public function create()
    {
        $produks = Produk::with('kategori')
            ->where('stok', '>', 0)
            ->get();

        return view('transaksis.create', compact('produks'));
    }

    // Menyimpan transaksi baru
    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah_beli' => 'required|integer|min:1'
        ], [
            'produk_id.required' => 'Produk wajib dipilih',
            'produk_id.exists' => 'Produk tidak valid',
            'jumlah_beli.required' => 'Jumlah beli wajib diisi',
            'jumlah_beli.integer' => 'Jumlah beli harus berupa angka',
            'jumlah_beli.min' => 'Jumlah beli minimal 1'
        ]);

        // Gunakan Database Transaction untuk memastikan data konsisten
        DB::beginTransaction();

        try {
            // Ambil data produk
            $produk = Produk::findOrFail($request->produk_id);

            // VALIDASI STOK: Cek apakah stok cukup
            if ($produk->stok < $request->jumlah_beli) {
                return redirect()->back()
                    ->with('error', "Stok tidak cukup! Stok tersedia: {$produk->stok}")
                    ->withInput();
            }

            // Hitung total bayar
            $total_bayar = $produk->harga * $request->jumlah_beli;

            // Simpan transaksi
            Transaksi::create([
                'tanggal_transaksi' => now()->format('Y-m-d'),
                'produk_id' => $request->produk_id,
                'jumlah_beli' => $request->jumlah_beli,
                'total_bayar' => $total_bayar
            ]);

            // KURANGI STOK OTOMATIS
            $produk->stok = $produk->stok - $request->jumlah_beli;
            $produk->save();

            // Commit transaksi jika semua berhasil
            DB::commit();

            return redirect()->route('transaksis.index')
                ->with('success', 'Transaksi berhasil! Stok produk telah dikurangi.');
        } catch (\Exception $e) {
            // Rollback jika ada error
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Transaksi gagal: ' . $e->getMessage())
                ->withInput();
        }
    }

    // API untuk get harga produk
    public function getHargaProduk($id)
    {
        try {
            $produk = Produk::findOrFail($id);

            return response()->json([
                'success' => true,
                'harga' => $produk->harga,
                'stok' => $produk->stok,
                'nama_produk' => $produk->nama_produk
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }
    }
}

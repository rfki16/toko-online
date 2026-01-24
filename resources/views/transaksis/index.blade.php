@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-clock-history"></i> Riwayat Transaksi Penjualan</h2>
        <a href="{{ route('transaksis.create') }}" class="btn btn-success">
            <i class="bi bi-cart-plus"></i> Transaksi Baru
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            @if ($transaksis->count() > 0)
                <!-- Summary -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h6>Total Transaksi</h6>
                                <h3>{{ $transaksis->count() }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h6>Total Penjualan</h6>
                                <h3>Rp {{ number_format($transaksis->sum('total_bayar'), 0, ',', '.') }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h6>Produk Terjual</h6>
                                <h3>{{ $transaksis->sum('jumlah_beli') }} Unit</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th width="5%">No</th>
                                <th>Tanggal</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga Satuan</th>
                                <th>Jumlah</th>
                                <th>Total Bayar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transaksis as $index => $transaksi)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $transaksi->tanggal_transaksi->format('d/m/Y') }}</td>
                                    <td>
                                        <strong>{{ $transaksi->produk->nama_produk }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ $transaksi->produk->kategori->nama_kategori }}
                                        </span>
                                    </td>
                                    <td>{{ $transaksi->produk->harga_format }}</td>
                                    <td>
                                        <span class="badge bg-info">
                                            {{ $transaksi->jumlah_beli }} unit
                                        </span>
                                    </td>
                                    <td>
                                        <strong class="text-success">{{ $transaksi->total_format }}</strong>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-secondary">
                            <tr>
                                <th colspan="5" class="text-end">Grand Total:</th>
                                <th>
                                    <span class="badge bg-info">
                                        {{ $transaksis->sum('jumlah_beli') }} unit
                                    </span>
                                </th>
                                <th>
                                    <strong class="text-success">
                                        Rp {{ number_format($transaksis->sum('total_bayar'), 0, ',', '.') }}
                                    </strong>
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-receipt" style="font-size: 4rem; color: #ccc;"></i>
                    <p class="text-muted mt-3">Belum ada transaksi. Silakan buat transaksi baru.</p>
                    <a href="{{ route('transaksis.create') }}" class="btn btn-success">
                        <i class="bi bi-cart-plus"></i> Buat Transaksi
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection

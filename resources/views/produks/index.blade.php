@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-box-seam"></i> Daftar Produk</h2>
        <a href="{{ route('produks.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Produk
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            @if ($produks->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th width="5%">No</th>
                                <th width="10%">Gambar</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th width="15%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($produks as $index => $produk)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_produk }}"
                                            class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                                    </td>
                                    <td>{{ $produk->nama_produk }}</td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ $produk->kategori->nama_kategori }}
                                        </span>
                                    </td>
                                    <td>{{ $produk->harga_format }}</td>
                                    <td>
                                        @if ($produk->stok > 10)
                                            <span class="badge bg-success">{{ $produk->stok }}</span>
                                        @elseif($produk->stok > 0)
                                            <span class="badge bg-warning">{{ $produk->stok }}</span>
                                        @else
                                            <span class="badge bg-danger">Habis</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('produks.edit', $produk->id) }}" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('produks.destroy', $produk->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
                    <p class="text-muted mt-3">Belum ada produk. Silakan tambahkan produk baru.</p>
                    <a href="{{ route('produks.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Produk
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Transaksi Baru')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-cart-plus"></i> Transaksi Penjualan Baru</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('transaksis.store') }}" method="POST" id="form-transaksi">
                        @csrf

                        <div class="mb-3">
                            <label for="produk_id" class="form-label">
                                Pilih Produk <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('produk_id') is-invalid @enderror" id="produk_id"
                                name="produk_id">
                                <option value="">-- Pilih Produk --</option>
                                @foreach ($produks as $produk)
                                    <option value="{{ $produk->id }}" data-harga="{{ $produk->harga }}"
                                        data-stok="{{ $produk->stok }}"
                                        {{ old('produk_id') == $produk->id ? 'selected' : '' }}>
                                        {{ $produk->nama_produk }} - {{ $produk->kategori->nama_kategori }}
                                        (Stok: {{ $produk->stok }})
                                    </option>
                                @endforeach
                            </select>
                            @error('produk_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Info Produk -->
                        <div id="info-produk" class="alert alert-info" style="display: none;">
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Harga Satuan:</strong>
                                    <p class="mb-0" id="display-harga">-</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Stok Tersedia:</strong>
                                    <p class="mb-0" id="display-stok">-</p>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="jumlah_beli" class="form-label">
                                Jumlah Beli <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control @error('jumlah_beli') is-invalid @enderror"
                                id="jumlah_beli" name="jumlah_beli" value="{{ old('jumlah_beli') }}"
                                placeholder="Masukkan jumlah" min="1">
                            @error('jumlah_beli')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Total Bayar -->
                        <div class="mb-3">
                            <label class="form-label">Total Bayar</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" class="form-control" id="total_bayar" readonly value="0"
                                    style="background-color: #e9ecef; font-weight: bold; font-size: 1.2rem;">
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle"></i> Proses Transaksi
                            </button>
                            <a href="{{ route('transaksis.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const produkSelect = document.getElementById('produk_id');
            const jumlahInput = document.getElementById('jumlah_beli');
            const totalInput = document.getElementById('total_bayar');
            const infoProduk = document.getElementById('info-produk');
            const displayHarga = document.getElementById('display-harga');
            const displayStok = document.getElementById('display-stok');

            let hargaSatuan = 0;
            let stokTersedia = 0;

            // Event: Pilih produk
            produkSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];

                if (this.value) {
                    hargaSatuan = parseFloat(selectedOption.dataset.harga);
                    stokTersedia = parseInt(selectedOption.dataset.stok);

                    // Tampilkan info produk
                    displayHarga.textContent = formatRupiah(hargaSatuan);
                    displayStok.textContent = stokTersedia + ' unit';
                    infoProduk.style.display = 'block';

                    // Set max jumlah beli sesuai stok
                    jumlahInput.max = stokTersedia;

                    // Hitung total jika jumlah sudah diisi
                    hitungTotal();
                } else {
                    infoProduk.style.display = 'none';
                    jumlahInput.value = '';
                    jumlahInput.max = '';
                    totalInput.value = '0';
                }
            });

            // Event: Input jumlah beli
            jumlahInput.addEventListener('input', function() {
                // Validasi tidak boleh lebih dari stok
                if (parseInt(this.value) > stokTersedia) {
                    alert('Jumlah beli tidak boleh lebih dari stok tersedia!');
                    this.value = stokTersedia;
                }

                hitungTotal();
            });

            // Fungsi hitung total
            function hitungTotal() {
                const jumlah = parseInt(jumlahInput.value) || 0;
                const total = hargaSatuan * jumlah;
                totalInput.value = formatRupiah(total);
            }

            // Fungsi format Rupiah
            function formatRupiah(angka) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0
                }).format(angka);
            }

            // Validasi sebelum submit
            document.getElementById('form-transaksi').addEventListener('submit', function(e) {
                const jumlah = parseInt(jumlahInput.value);

                if (!produkSelect.value) {
                    e.preventDefault();
                    alert('Silakan pilih produk terlebih dahulu!');
                    return;
                }

                if (!jumlah || jumlah < 1) {
                    e.preventDefault();
                    alert('Jumlah beli harus minimal 1!');
                    return;
                }

                if (jumlah > stokTersedia) {
                    e.preventDefault();
                    alert('Jumlah beli tidak boleh lebih dari stok tersedia!');
                    return;
                }
            });
        });
    </script>
@endsection


@extends('layout.admin')

@section('title', 'Detail Produk')
@section('subtitle', 'Informasi lengkap produk RupaKa')

@section('content')

<div class="detail-product-card">

    <div class="row g-4 align-items-start">

        <!-- Poster / Gambar Produk -->
        <div class="col-md-4">

            @if ($desain->gambar_desain)
                <img
                    src="{{ asset('storage/' . $desain->gambar_desain) }}"
                    alt="{{ $desain->nama_produk }}"
                    class="detail-product-image"
                >
            @else
                <div class="detail-image-placeholder">
                    <i class="bi bi-image"></i>
                </div>
            @endif

        </div>

        <!-- Informasi Produk -->
        <div class="col-md-8">

            <div class="detail-info">

                <h3 class="detail-product-name">
                    {{ $desain->nama_produk }}
                </h3>

                <!-- Kategori -->
                <div class="detail-item">
                    <span class="detail-label">Kategori</span>
                    <p class="detail-value">
                        {{ $desain->kategori?->nama_kategori ?? '-' }}
                    </p>
                </div>

                <!-- Deskripsi -->
                <div class="detail-item">
                    <span class="detail-label">Deskripsi</span>
                    <p class="detail-value">
                        {{ $desain->deskripsi ?: 'Tidak ada deskripsi.' }}
                    </p>
                </div>

                <!-- Harga -->
                <div class="detail-item">
                    <span class="detail-label">Harga Produk</span>
                    <p class="detail-price">
                        Rp{{ number_format($desain->harga, 0, ',', '.') }}
                    </p>
                </div>

                <!-- Stok -->
                <div class="detail-item">
                    <span class="detail-label">Stok Produk</span>
                    <p class="detail-value">
                        {{ number_format($desain->stok) }} unit
                    </p>
                </div>

                <!-- Status -->
                <div class="detail-item">
                    <span class="detail-label">Status Produk</span>

                    @if ($desain->status == 'tersedia')
                        <span class="detail-status">
                            <i class="bi bi-check-circle-fill"></i>
                            Tersedia
                        </span>
                    @else
                        <span class="detail-status habis">
                            <i class="bi bi-x-circle-fill"></i>
                            Habis
                        </span>
                    @endif
                </div>

                <!-- Tombol -->
                <div class="d-flex gap-2 mt-4">

                    <a href="{{ route('admin.desain.index') }}"
                       class="btn-detail-back">
                        <i class="bi bi-arrow-left"></i>
                        Kembali
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

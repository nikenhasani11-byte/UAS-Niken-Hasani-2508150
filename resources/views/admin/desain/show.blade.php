
@extends('layout.admin')

@section('title', 'Detail Produk')
@section('subtitle', 'Informasi lengkap produk RupaKa')

@section('content')

<style>
    .detail-product-card {
        background: #ffffff;
        border-radius: 25px;
        padding: 35px;
        box-shadow: 0 3px 12px rgba(0,0,0,.04);
    }

    .detail-product-image {
        width: 100%;
        max-height: 480px;
        object-fit: contain;
        object-position: top center;
        border-radius: 15px;
        background: #f6f8f7;
        padding: 10px;
    }

    .detail-image-placeholder {
        width: 100%;
        min-height: 300px;
        border-radius: 15px;
        background: #f3f5f4;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #9aa59f;
        font-size: 55px;
    }

    .detail-info {
        text-align: left;
    }

    .detail-product-name {
        font-size: 27px;
        font-weight: 700;
        color: #10251c;
        margin-bottom: 25px;
    }

    .detail-item {
        margin-bottom: 22px;
    }

    .detail-label {
        display: block;
        color: #84918a;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .detail-value {
        color: #26362e;
        font-size: 15px;
        line-height: 1.7;
        margin-bottom: 0;
    }

    .detail-price {
        color: #003c2b;
        font-size: 23px;
        font-weight: 700;
    }

    .detail-status {
        display: inline-block;
        padding: 7px 15px;
        border-radius: 20px;
        background: #e5f8ed;
        color: #20a45b;
        font-size: 13px;
        font-weight: 600;
    }

    .detail-status.habis {
        background: #ffe9e9;
        color: #d94343;
    }

    .btn-detail-back {
        background: #b5f000;
        color: #10251c;
        border: none;
        border-radius: 13px;
        padding: 12px 22px;
        text-decoration: none;
        font-weight: 600;
    }

    .btn-detail-edit {
        background: #003c2b;
        color: #ffffff;
        border-radius: 13px;
        padding: 12px 22px;
        text-decoration: none;
        font-weight: 600;
    }

    .btn-detail-back:hover,
    .btn-detail-edit:hover {
        opacity: .85;
        color: inherit;
    }

    @media (max-width: 767px) {
        .detail-product-card {
            padding: 20px;
        }

        .detail-product-name {
            font-size: 22px;
            margin-top: 20px;
        }
    }
</style>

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


@extends('layout.customer')

@section('title', 'Detail Produk')
@section('subtitle', 'Informasi lengkap produk RupaKa')

@section('content')

<div class="row g-4 align-items-start">

    <!-- Gambar Produk -->
    <div class="col-md-5">
        @if ($desain->gambar_desain)
            <img
                src="{{ asset('storage/' . $desain->gambar_desain) }}"
                alt="{{ $desain->nama_produk }}"
                class="img-fluid rounded-4 w-100"
                style="max-height: 500px; object-fit: contain;"
            >
        @else
            <div class="bg-light rounded-4 d-flex justify-content-center align-items-center"
                 style="height: 350px;">
                <i class="bi bi-image fs-1 text-secondary"></i>
            </div>
        @endif
    </div>

    <!-- Informasi Produk -->
    <div class="col-md-7 text-start">

        <h2 class="fw-bold mb-3">
            {{ $desain->nama_produk }}
        </h2>

        <div class="mb-3">
            <small class="text-muted">Kategori</small>
            <p class="fw-semibold">
                {{ $desain->kategori?->nama_kategori ?? '-' }}
            </p>
        </div>

        <div class="mb-3">
            <small class="text-muted">Deskripsi Produk</small>
            <p>
                {{ $desain->deskripsi }}
            </p>
        </div>

        <div class="mb-3">
            <small class="text-muted">Harga</small>
            <h3 class="fw-bold" style="color: #003c2b;">
                Rp{{ number_format($desain->harga, 0, ',', '.') }}
            </h3>
        </div>

        <div class="mb-3">
            <small class="text-muted">Stok Tersedia</small>
            <p class="fw-semibold">
                {{ $desain->stok }} unit
            </p>
        </div>

        <div class="mb-4">
            @if ($desain->status == 'tersedia' && $desain->stok > 0)
                <span class="badge bg-success">Tersedia</span>
            @else
                <span class="badge bg-danger">Habis</span>
            @endif
        </div>

        <!-- Checkout -->
        @if ($desain->status == 'tersedia' && $desain->stok > 0)

            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf

                <input type="hidden"
                       name="id_desain"
                       value="{{ $desain->id_desain }}">

                <div class="mb-3">
                    <label for="jumlah" class="form-label">
                        Jumlah Pembelian
                    </label>

                    <input
                        type="number"
                        name="jumlah"
                        id="jumlah"
                        class="form-control"
                        value="1"
                        min="1"
                        max="{{ $desain->stok }}"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="bi bi-bag-check"></i>
                    Checkout Sekarang
                </button>
            </form>

        @else
            <button class="btn btn-secondary" disabled>
                Stok Habis
            </button>
        @endif

        <a href="{{ route('user.products') }}"
           class="btn btn-outline-secondary ms-2">
            Kembali ke Katalog
        </a>

    </div>

</div>

@endsection

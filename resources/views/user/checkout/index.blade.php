
@extends('layout.customer')

@section('title', 'Checkout Pesanan')
@section('subtitle', 'Lengkapi informasi pembeli dan kebutuhan desain kamu')

@section('content')
<div class="checkout-page text-start"></div>

        <!-- Notifikasi -->
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('checkout.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

     <div class="row g-4">

        <!-- INFORMASI PEMBELI DAN DESAIN -->
        <div class="col-lg-7">

            <div class="card border-0 shadow-sm rounded-4 p-4">

            <h5 class="fw-bold mb-4">
                <i class="bi bi-palette me-2"></i>
                Detail Permintaan Desain
            </h5>

            <!-- Deskripsi -->
            <div class="mb-3">
                <label class="form-label">Deskripsi Permintaan</label>
                <textarea
                    name="deskripsi"
                    class="form-control"
                    rows="5"
                    placeholder="Jelaskan kebutuhan desain yang kamu inginkan..."
                    required>{{ old('deskripsi') }}</textarea>
            </div>

            <!-- Color Palette -->
            <div class="mb-3">
                <label class="form-label">Color Palette</label>
                <input
                    type="text"
                    name="palet_warna"
                    class="form-control"
                    value="{{ old('palet_warna') }}"
                    placeholder="Contoh: Hijau, Putih, Hitam">
            </div>

            <!-- Gambar Referensi -->
            <div class="mb-3">
                <label class="form-label">Gambar Referensi</label>
                <input
                    type="file"
                    name="gambar_referensi"
                    class="form-control"
                    accept=".jpg,.jpeg,.png,.webp">
                <small class="text-muted">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                </small>
            </div>

            <!-- Tanggal Deadline -->
            <div class="mb-3">
                <label class="form-label">Tanggal Deadline</label>
                <input
                    type="date"
                    name="tanggal_deadline"
                    class="form-control"
                    value="{{ old('tanggal_deadline') }}"
                    min="{{ date('Y-m-d') }}"
                    required>
            </div>

        </div>

        </div>

        <!-- KANAN: RINGKASAN PESANAN -->
        <div class="col-lg-5">

            <div class="card border-0 shadow-sm rounded-4 p-4">

                <h5 class="fw-bold mb-4">
                    <i class="bi bi-receipt me-2"></i>
                    Ringkasan Pesanan
                </h5>

                @foreach($checkoutItems as $item)

                    <div class="d-flex gap-3 mb-3">

                        @if($item['desain']->gambar_desain)
                            <img
                                src="{{ asset('storage/' . $item['desain']->gambar_desain) }}"
                                alt="{{ $item['desain']->nama_produk }}"
                                width="75"
                                height="85"
                                class="rounded-3"
                                style="object-fit: cover;">
                        @endif

                        <div class="flex-grow-1">

                            <h6 class="fw-bold mb-1">
                                {{ $item['desain']->nama_produk }}
                            </h6>

                            <small class="text-muted">
                                Jumlah: {{ $item['jumlah'] }}
                            </small>

                            <p class="fw-semibold mt-2 mb-0">
                                Rp{{ number_format($item['subtotal'], 0, ',', '.') }}
                            </p>

                        </div>

                    </div>

                    <hr>

                @endforeach

                <div class="d-flex justify-content-between mb-3">
                    <span>Subtotal</span>

                    <strong>
                        Rp{{ number_format($total, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-bold">Total Pembayaran</span>

                    <h5 class="fw-bold text-success">
                        Rp{{ number_format($total, 0, ',', '.') }}
                    </h5>
                </div>

                <button type="submit"
                        class="btn btn-success w-100 py-3">
                    <i class="bi bi-arrow-right-circle me-2"></i>
                    Lanjut ke Pembayaran
                </button>

                <a href="{{ route('cart.index') }}"
                   class="btn btn-outline-secondary w-100 mt-2">
                    Kembali ke Keranjang
                </a>

            </div>

        </div>

    </div>

</form>

@endsection

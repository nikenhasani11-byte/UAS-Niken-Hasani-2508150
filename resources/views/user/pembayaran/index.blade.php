
@extends('layout.customer')

@section('title', 'Pembayaran')
@section('subtitle', 'Selesaikan pembayaran pesanan kamu')

@section('content')

<div class="container-fluid text-start">

    <!-- Notifikasi -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row g-4">

        <!-- INFORMASI PEMBAYARAN -->
        <div class="col-lg-7">

            <div class="card border-0 shadow-sm rounded-4 p-4">

                <h4 class="fw-bold mb-3">
                    <i class="bi bi-credit-card me-2"></i>
                    Metode Pembayaran
                </h4>

                <p class="text-muted">
                    Pilih metode pembayaran untuk menyelesaikan pesanan.
                </p>

                <!-- Metode QRIS Default -->
                <div class="border rounded-4 p-3 mb-4">

                    <div class="d-flex align-items-center gap-3">

                        <input
                            type="radio"
                            name="metode_pembayaran"
                            value="QRIS"
                            checked
                            disabled
                        >

                        <div class="flex-grow-1">

                            <h5 class="fw-bold mb-1">
                                QRIS
                            </h5>

                            <small class="text-muted">
                                Pembayaran menggunakan QR Code
                            </small>

                        </div>

                        <span class="badge bg-success">
                            Default
                        </span>

                    </div>

                </div>

                <!-- QRIS -->
                                
                <div class="text-center border rounded-4 p-4">
                    <h5 class="fw-bold mb-3">
                        Scan QRIS untuk Membayar
                    </h5>
                    <img
                        src="{{ asset('assetsUser/img/qris-rupaka.jpeg') }}"
                        alt="QRIS RupaKa"
                        class="img-fluid mb-3"
                        style="max-width: 280px; width: 100%;"
                    >
                    <p class="text-muted">
                        Buka aplikasi pembayaran yang mendukung QRIS,
                        kemudian scan kode pembayaran.
                    </p>
                </div>

                <div class="alert alert-info mt-4">
                    <i class="bi bi-info-circle me-2"></i>
                    Pastikan nominal pembayaran sesuai dengan total pesanan
                    sebelum melakukan transaksi.
                </div>

            </div>

        </div>

        <!-- RINGKASAN PESANAN -->
        <div class="col-lg-5">

            <div class="card border-0 shadow-sm rounded-4 p-4">

                <h5 class="fw-bold mb-4">
                    Ringkasan Pembayaran
                </h5>

                <div class="mb-3">
                    <small class="text-muted">Kode Pesanan</small>

                    <h6 class="fw-bold">
                        {{ $kodePesanan }}
                    </h6>
                </div>

                <hr>

                @foreach($pesanan as $item)

                    <div class="d-flex justify-content-between mb-3">

                        <div>
                            <h6 class="fw-semibold mb-1">
                                {{ $item->nama_desain }}
                            </h6>

                            <small class="text-muted">
                                {{ $item->jumlah }} produk
                            </small>
                        </div>

                        <strong>
                            Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                        </strong>

                    </div>

                @endforeach

                <hr>

                <div class="d-flex justify-content-between align-items-center">

                    <span class="fw-bold">
                        Total Pembayaran
                    </span>

                    <h4 class="fw-bold text-success mb-0">
                        Rp{{ number_format($total, 0, ',', '.') }}
                    </h4>

                </div>

                <div class="mt-4">
                    <span class="badge bg-success">
                        Menunggu Pembayaran
                    </span>
                </div>

                <a href="{{ route('user.pesanan.index') }}"
                   class="btn btn-outline-secondary w-100 mt-4">
                    Lihat Pesanan Saya
                </a>

            </div>

        </div>

    </div>

</div>

@endsection

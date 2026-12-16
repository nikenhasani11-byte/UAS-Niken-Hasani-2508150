@extends('layout.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Selamat datang di halaman dashboard admin')

@section('content')
    <div class="row g-4">

        <!-- {{-- TOTAL DESAIN --}} -->
        <div class="col-sm-6 col-lg-3">
            <div class="card card-custom card-hover-shadow h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="card-title">Total Desain</h6>
                        <h3 class="card-value">{{ $totalDesain }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- {{-- PESANAN SELESAI --}} -->
        <div class="col-sm-6 col-lg-3">
            <div class="card card-custom card-hover-shadow h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="card-title">Pesanan Selesai</h6>
                        <h3 class="card-value">{{ $pesananSelesai }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- {{-- PESANAN BELUM SELESAI --}} -->
        <div class="col-sm-6 col-lg-3">
            <div class="card card-custom card-hover-shadow h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="card-title">Pesanan Belum Selesai</h6>
                        <h3 class="card-value">{{ $pesananBerjalan }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- {{-- TOTAL PENDAPATAN --}} -->
        <div class="col-sm-6 col-lg-3">
            <div class="card card-custom card-hover-shadow h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="card-title">Total Pendapatan</h6>
                        <h3 class="card-value">
                            Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
 
    </div>
@endsection

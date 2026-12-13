@extends('layout.customer')

@section('title', 'Dashboard')
@section('subtitle', 'Selamat datang di Dashboard Customer RupaKa')

@section('content')

<div class="customer-dashboard-wrapper">

    <div class="row g-4">

        <!-- Total Pesanan -->
        <div class="col-12 col-md-6 col-xl-3">

            <div class="customer-stat-card">

                <div class="customer-stat-icon text-primary">
                    <i class="bi bi-bag-check"></i>
                </div>

                <div class="customer-stat-label">
                    Total Pesanan
                </div>

                <div class="customer-stat-number">
                    {{ $totalPesanan }}
                </div>

            </div>

        </div>

        <!-- Pesanan Selesai -->
        <div class="col-12 col-md-6 col-xl-3">

            <div class="customer-stat-card">

                <div class="customer-stat-icon text-success">
                    <i class="bi bi-check-circle"></i>
                </div>

                <div class="customer-stat-label">
                    Pesanan Selesai
                </div>

                <div class="customer-stat-number">
                    {{ $pesananSelesai }}
                </div>

            </div>

        </div>

        <!-- Pesanan Belum Selesai -->
        <div class="col-12 col-md-6 col-xl-3">

            <div class="customer-stat-card">

                <div class="customer-stat-icon text-danger">
                    <i class="bi bi-x-circle"></i>
                </div>

                <div class="customer-stat-label">
                    Pesanan Belum Selesai
                </div>

                <div class="customer-stat-number">
                    {{ $pesananBelumSelesai }}
                </div>

            </div>

        </div>

        <!-- Total Nilai Pesanan -->
        <div class="col-12 col-md-6 col-xl-3">

            <div class="customer-stat-card">

                <div class="customer-stat-icon text-info">
                    <i class="bi bi-tags"></i>
                </div>

                <div class="customer-stat-label">
                    Total Nilai Pesanan
                </div>

                <div class="customer-stat-money">
                    Rp{{ number_format($totalNilaiPesanan, 0, ',', '.') }}
                </div>

            </div>

        </div>

    </div>

</div>

@endsection

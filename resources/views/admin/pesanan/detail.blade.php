@extends('layout.admin')

@section('title', 'Detail Pesanan')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Detail Pesanan</h3>

        <a href="{{ route('admin.pesanan.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </div>

    {{-- INFORMASI PESANAN --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5>Informasi Pesanan</h5>
        </div>

        <div class="card-body">

            <table class="table table-bordered">
                <tr>
                    <th width="30%">Kode Pesanan</th>
                    <td>{{ $detail->kode_pesanan }}</td>
                </tr>

                <tr>
                    <th>Nama Pelanggan</th>
                    <td>{{ $detail->nama_pelanggan }}</td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>{{ $detail->email }}</td>
                </tr>

                <tr>
                    <th>Nama Produk</th>
                    <td>{{ $detail->nama_desain }}</td>
                </tr>

                <tr>
                    <th>Jumlah</th>
                    <td>{{ $detail->jumlah }}</td>
                </tr>

                <tr>
                    <th>Total Harga</th>
                    <td>
                        Rp {{ number_format($detail->total_harga, 0, ',', '.') }}
                    </td>
                </tr>
            </table>

        </div>
    </div>

    {{-- REQUEST CUSTOMER --}}
    <div class="card mb-4">

        <div class="card-header">
            <h5>Detail Request Desain Customer</h5>
        </div>

        <div class="card-body">

            <table class="table table-bordered">
                <tr>
                    <th>Deskripsi Permintaan</th>
                    <td>{{ $detail->deskripsi ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Color Palette</th>
                    <td>{{ $detail->palet_warna ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Gambar Referensi</th>
                    <td>
                        @if($detail->gambar_referensi)
                            <img
                                src="{{ asset('storage/' . $detail->gambar_referensi) }}"
                                width="150"
                                class="rounded"
                                alt="Gambar Referensi">
                        @else
                            Belum ada gambar referensi.
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Tanggal Deadline</th>
                    <td>{{ $detail->tanggal_deadline ?? '-' }}</td>
                </tr>

            </table>

        </div>

    </div>

</div>

@endsection
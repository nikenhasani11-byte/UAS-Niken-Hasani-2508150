
@extends('layout.customer')

@section('title', 'Pesanan Saya')
@section('subtitle', 'Daftar pesanan produk desain kamu di RupaKa')

@section('content')

<div class="table-responsive">
    <table class="table table-hover align-middle">

        <thead>
            <tr>
                <th>NO</th>
                <th>KODE PESANAN</th>
                <th>NAMA DESAIN</th>
                <th>JUMLAH</th>
                <th>TOTAL HARGA</th>
                <th>STATUS</th>
                <th>TANGGAL</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pesanan as $index => $item)
                <tr>
                    <td>{{ $pesanan->firstItem() + $index }}</td>

                    <td>{{ $item->kode_pesanan }}</td>

                    <td>{{ $item->nama_desain }}</td>

                    <td>{{ $item->jumlah }}</td>

                    <td>
                        Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                    </td>

                    <td>
                        {{ ucfirst(str_replace('_', ' ', $item->status_pesanan)) }}
                    </td>

                    <td>
                        {{ date('d/m/Y', strtotime($item->created_at)) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-4">
                        Kamu belum memiliki pesanan.
                    </td>
                </tr>
            @endforelse
        </tbody>

    </table>
</div>

<div class="mt-3">
    {{ $pesanan->links() }}
</div>

@endsection

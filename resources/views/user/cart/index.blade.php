
@extends('layout.customer')

@section('title', 'Keranjang')
@section('subtitle', 'Periksa produk yang akan kamu pesan')

@section('content')

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>
    </div>
@endif
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="table-responsive">
    <table class="table align-middle">

        <thead>
            <tr>
                <th>GAMBAR</th>
                <th>NAMA PRODUK</th>
                <th>HARGA</th>
                <th>JUMLAH</th>
                <th>SUBTOTAL</th>
                <th>AKSI</th>
            </tr>
        </thead>

        <tbody>
            @forelse($cartItems as $id => $item)
                <tr>
                    <td>
                        @if($item['desain']->gambar_desain)
                            <img
                                src="{{ asset('storage/' . $item['desain']->gambar_desain) }}"
                                width="65"
                                height="65"
                                style="object-fit:cover;border-radius:8px;"
                                alt="{{ $item['desain']->nama_produk }}"
                            >
                        @endif
                    </td>

                    <td>
                        {{ $item['desain']->nama_produk }}
                    </td>

                    <td>
                        Rp{{ number_format($item['desain']->harga, 0, ',', '.') }}
                    </td>

                    <td>
                        {{ $item['jumlah'] }}
                    </td>

                    <td>
                        Rp{{ number_format($item['subtotal'], 0, ',', '.') }}
                    </td>

                    <td>
                <form action="{{ route('cart.remove', $id) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="bi bi-trash"></i> Hapus
                    </button>

                </form>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="6" class="text-center py-4">
                        Keranjang kamu masih kosong.
                    </td>
                </tr>
            @endforelse
        </tbody>

    </table>
</div>

@if($cartItems->isNotEmpty())
    <div class="text-end mt-4">

        <h5>
            Total Pembayaran:
            <strong>
                Rp{{ number_format($total, 0, ',', '.') }}
            </strong>
        </h5>

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf

                <a href="{{ route('checkout.create') }}"
                class="btn btn-success">
                    <i class="bi bi-bag-check"></i>
                    Checkout
                </a>
        </form>

    </div>
@endif

@endsection

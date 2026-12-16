@extends('layout.customer')

@section('title', 'Products')
@section('subtitle', 'Temukan berbagai desain kreatif sesuai kebutuhanmu')
@section('content')

    <!-- START PRODUCT -->
    <section class="section-padding">
        <div class="container">

            <!-- START PENCARIAN DAN FILTER -->
            <div class="row mb-4">

                <div class="col-lg-6 col-md-6 mb-3">
                    <form action="{{ route('katalog.index') }}" method="GET">
                        <div class="input-group">
                            <input type="text"
                                name="search"
                                class="form-control"
                                placeholder="Cari desain..."
                                value="{{ request('search') }}">

                            <button class="btn btn-primary" type="submit">
                                <i class="ti-search"></i> Cari
                            </button>
                        </div>
                    </form>
                </div>

            </div>
            <!-- END PENCARIAN DAN FILTER -->

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
            @endif

            <!-- START DAFTAR PRODUK -->
            <div class="row">

                @forelse ($designs as $item)

                    <div class="col-lg-4 col-md-6">

                        <div class="single_c_item">

                            <!-- Gambar Produk -->
                            <div class="single_c_img">
                                @if ($item->gambar_desain)
                                    <img
                                        src="{{ asset('storage/' . $item->gambar_desain) }}"
                                        class="img-fluid"
                                        alt="{{ $item->nama_produk }}"
                                    >
                                @endif

                                <span>
                                    {{ $item->kategori?->nama_kategori ?? 'Tanpa Kategori' }}
                                </span>
                            </div>

                            <!-- Nama Produk -->
                            <h4>{{ $item->nama_produk }}</h4>

                            <!-- Deskripsi -->
                            <p>{{ $item->deskripsi }}</p>

                            <!-- Harga -->
                            <p>
                                Rp{{ number_format($item->harga, 0, ',', '.') }}
                            </p>

                            <!-- Tombol Lihat Detail -->
                            <a href="{{ route('product.show', $item->id_desain) }}"
                            class="btn btn-outline-success">
                                Lihat Detail
                            </a>


                            <!-- FORM TAMBAH KE KERANJANG -->
                            <form action="{{ route('cart.add') }}" method="POST">
                                @csrf

                                <input
                                    type="hidden"
                                    name="id_desain"
                                    value="{{ $item->id_desain }}"
                                >

                                <input
                                    type="hidden"
                                    name="jumlah"
                                    value="1"
                                >

                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-cart-plus"></i>
                                    Tambah ke Keranjang
                                </button>
                            </form>


                        </div>

                    </div>

                @empty
                    <p>Belum ada produk tersedia.</p>
                @endforelse

            </div>
            <!-- END ROW -->


            <!-- START PAGINATION -->
            <div class="row mt-4">
                <div class="col-12 d-flex justify-content-center">

                    {{ $designs->withQueryString()->links() }}

                </div>
            </div>
            <!-- END PAGINATION -->

        </div>
    </section>
    <!-- END PRODUCT -->

@endsection

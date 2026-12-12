
@extends('layout.user')

@section('title', 'RupaKa - Katalog Design')

@section('content')

    <!-- START SECTION TOP -->
    <section class="section-top">
        <div class="container">
            <div class="col-lg-10 offset-lg-1 text-center">
                <div class="section-top-title wow fadeInRight"
                    data-wow-duration="1s"
                    data-wow-delay="0.3s"
                    data-wow-offset="0">
                    <h1>Products</h1>
                    <p>Temukan berbagai desain kreatif sesuai kebutuhanmu.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- END SECTION TOP -->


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

                <div class="col-lg-6 col-md-6 mb-3">
                    <form action="{{ route('katalog.index') }}" method="GET">
                        <select name="kategori"
                            class="form-control"
                            onchange="this.form.submit()">

                            <option value="">Semua Kategori</option>

                            @foreach ($kategori as $kat)
                                <option value="{{ $kat->id }}"
                                    {{ request('kategori') == $kat->id ? 'selected' : '' }}>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach

                        </select>
                    </form>
                </div>

            </div>
            <!-- END PENCARIAN DAN FILTER -->


            <!-- START DAFTAR PRODUK -->
            <div class="row">

                @forelse ($designs as $item)

                    <div class="col-lg-4 col-sm-6 col-xs-12 mb-4">

                        <div class="single_course">

                            <!-- GAMBAR PRODUK -->
                            <div class="single_c_img">

                                <img
                                    src="{{ asset('storage/' . $item->gambar_produk) }}"
                                    class="img-fluid"
                                    alt="{{ $item->nama_produk }}"
                                    onerror="this.src='{{ asset('assetsUser/img/course/1.png') }}'">

                                <span>
                                    {{ $item->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                                </span>

                            </div>


                            <!-- NAMA PRODUK -->
                            <h4>
                                <a href="{{ url('/produk/' . $item->id) }}">
                                    {{ $item->nama_produk }}
                                </a>
                            </h4>


                            <!-- DESKRIPSI -->
                            <p>
                                {{ Str::limit($item->deskripsi, 80) }}
                            </p>


                            <!-- HARGA -->
                            <div class="price">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </div>


                            <!-- STATUS STOK -->
                            @if ($item->stok > 0)

                                <div class="price text-success">
                                    Status - Tersedia ({{ $item->stok }})
                                </div>

                            @else

                                <div class="price text-danger">
                                    Status - Habis
                                </div>

                            @endif


                            <!-- TOMBOL TAMBAH KERANJANG -->
                            @if ($item->stok > 0)

                                <form action="{{ url('/keranjang/tambah') }}"
                                    method="POST">

                                    @csrf

                                    <input type="hidden"
                                        name="id_produk"
                                        value="{{ $item->id }}">

                                    <button type="submit"
                                        class="btn btn-primary btn-sm mt-2">

                                        <i class="ti-shopping-cart"></i>
                                        Tambah ke Keranjang

                                    </button>

                                </form>

                            @else

                                <button class="btn btn-secondary btn-sm mt-2"
                                    disabled>
                                    Stok Habis
                                </button>

                            @endif

                        </div>

                    </div>
                    <!-- END COL -->


                @empty

                    <div class="col-12 text-center">

                        <h4>Belum Ada Design</h4>

                        <p>
                            Maaf, belum ada desain yang tersedia
                            atau sesuai dengan pencarian kamu.
                        </p>

                    </div>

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

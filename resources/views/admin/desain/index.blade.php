@extends('layout.admin')

@section('title', 'Data Produk')
@section('subtitle', 'Data-data produk yang tersedia di RupaKa')

@section('content')

<div class="product-card">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Tombol Tambah Produk -->
    <div class="d-flex justify-content-end mb-4">
        <a href="{{ route('admin.desain.create') }}"
           class="product-add-btn">
            <i class="bi bi-plus-lg"></i>
            Tambah Produk
        </a>
    </div>

    <!-- Tabel Produk -->
    <div class="product-table-wrapper">
        <table class="product-table">

            <thead>
                <tr>
                    <th>NO</th>
                    <th>GAMBAR</th>
                    <th>NAMA PRODUK</th>
                    <th>KATEGORI</th>
                    <th>DESKRIPSI</th>
                    <th>HARGA</th>
                    <th>STOK</th>
                    <th>STATUS</th>
                    <th>AKSI</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($designs as $index => $item)

                    <tr>
                        <td>
                            {{ $designs->firstItem() + $index }}
                        </td>

                        <!-- Gambar -->
                        <td>
                            @if($item->gambar_desain)
                                <img
                                    src="{{ asset('storage/' . $item->gambar_desain) }}"
                                    alt="{{ $item->nama_produk }}"
                                    class="product-image"
                                >
                            @else
                                <span class="product-image-empty">
                                    <i class="bi bi-image"></i>
                                </span>
                            @endif
                        </td>

                        <!-- Nama Produk -->
                        <td>
                            <strong>{{ $item->nama_produk }}</strong>
                        </td>

                        <!-- Kategori -->
                        <td>
                            {{ $item->kategori?->nama_kategori ?? '-' }}
                        </td>

                        <!-- Deskripsi -->
                        <td>
                            <div class="product-description">
                                {{ $item->deskripsi }}
                            </div>
                        </td>

                        <!-- Harga -->
                        <td>
                            Rp{{ number_format($item->harga, 0, ',', '.') }}
                        </td>

                        <!-- Stok -->
                        <td>
                            {{ $item->stok }}
                        </td>

                        <!-- Status -->
                        <td>
                            @if($item->status == 'tersedia')
                                <span class="status-tersedia">
                                    ● Tersedia
                                </span>
                            @else
                                <span class="status-habis">
                                    ● Habis
                                </span>
                            @endif
                        </td>

                        <!-- Aksi -->
                        <td>
                            <a href="{{ route('admin.desain.show', $item->id_desain) }}"
                               class="btn-product-action btn-detail">
                                <i class="bi bi-eye"></i> Detail
                            </a>

                            <a href="{{ route('admin.desain.edit', $item->id_desain) }}"
                               class="btn-product-action btn-edit">
                                <i class="bi bi-pencil"></i> Edit
                            </a>

                            <form action="{{ route('admin.desain.destroy', $item->id_desain) }}"
                                  method="POST"
                                  style="display:inline-block"
                                  onsubmit="return confirm('Apakah kamu yakin ingin menghapus produk ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn-product-action btn-delete">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="9" class="text-center py-5">
                            Belum ada produk.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $designs->links() }}
    </div>
@endsection
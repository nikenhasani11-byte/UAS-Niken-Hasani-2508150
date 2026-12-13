
@extends('layout.admin')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2>Order List</h2>
        <p>Daftar transaksi pemesanan produk RupaKa</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">

        <div class="table-responsive">
            <table class="table align-middle">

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
                    @forelse ($pesanan as $index => $item)

                        <tr>
                            <!-- Nomor -->
                            <td>
                                {{ $pesanan->firstItem() + $index }}
                            </td>

                            <!-- Gambar -->
                            <td>
                                @if ($item->gambar_desain)
                                    <img
                                        src="{{ asset('storage/' . $item->gambar_desain) }}"
                                        alt="{{ $item->nama_produk }}"
                                        width="65"
                                        height="65"
                                        style="object-fit: cover; border-radius: 8px;"
                                    >
                                @else
                                    <span class="text-muted">Tidak ada gambar</span>
                                @endif
                            </td>

                            <!-- Nama Produk -->
                            <td>
                                {{ $item->nama_produk }}
                            </td>

                            <!-- Kategori -->
                            <td>
                                {{ $item->kategori?->nama_kategori ?? '-' }}
                            </td>

                            <!-- Deskripsi -->
                            <td>
                                {{ \Illuminate\Support\Str::limit($item->deskripsi, 45) }}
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
                                @if ($item->status == 'tersedia')
                                    <span class="badge bg-success">
                                        Tersedia
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Habis
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td>
                                <a href="{{ route('admin.desain.show', $item->id_desain) }}"
                                class="btn btn-sm btn-success">
                                    Detail
                                </a>

                                <a href="{{ route('admin.desain.edit', $item->id_desain) }}"
                                class="btn btn-sm btn-warning">
                                    Edit
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center py-4">
                                Belum ada produk.
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="mt-3">
            {{ $pesanan->links() }}
        </div>


        </div>
    </div>

</div>

@endsection

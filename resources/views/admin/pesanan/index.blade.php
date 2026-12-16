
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
            <table class="table table-hover align-middle order-list-table">
                <thead>
                    <tr class="text-center">
                        <th>NO</th>
                        <th>ID PESANAN</th>
                        <th>NAMA PELANGGAN</th>
                        <th>NAMA PRODUK</th>
                        <th>TOTAL HARGA</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pesanan as $index => $item)

                        <tr>
                            <td class="text-center">
                                {{ $pesanan->firstItem() + $index }}
                            </td>
                            <td class="text-center">
                                <span class="fw-semibold">
                                    {{ $item->kode_pesanan }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold">
                                    {{ $item->nama_pelanggan ?? '-' }}
                                </div>

                                <small class="text-muted">
                                    {{ $item->email ?? '-' }}
                                </small>
                            </td>
                            <td class="text-center">
                                {{ $item->nama_produk ?? '-' }}
                            </td>

                            <td class="text-center">
                                Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                            </td>

                    <td class="text-center">
                        <form
                            action="{{ route('admin.pesanan.updateStatus', $item->id_pesanan) }}"
                            method="POST"
                        >
                            @csrf
                            @method('PATCH')

                            <select
                                name="status_pengerjaan"
                                class="form-select form-select-sm mb-2"
                            >
                                <option value="sedang_diproses"
                                    {{ $item->status_pengerjaan == 'sedang_diproses' ? 'selected' : '' }}>
                                    Sedang Diproses
                                </option>

                                <option value="selesai"
                                    {{ $item->status_pengerjaan == 'selesai' ? 'selected' : '' }}>
                                    Selesai
                                </option>
                            </select>

                            <button type="submit" class="btn btn-success btn-sm w-100">
                                Update Status
                            </button>
                        </form>
                    </td>

                    <!-- KOLOM AKSI -->
                    <td class="text-center">
                        <a
                            href="{{ route('admin.pesanan.detail', $item->id_pesanan) }}"
                            class="btn btn-primary btn-sm text-nowrap"
                        >
                            <i class="fas fa-eye me-1"></i>
                            Lihat Detail
                        </a>
                    </td>
                </tr>
                    @empty

                        <tr>
                            <td colspan="7" class="text-center py-4">
                                Belum ada data pesanan.
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">

            <small class="text-muted">
                Menampilkan {{ $pesanan->firstItem() ?? 0 }}
                sampai {{ $pesanan->lastItem() ?? 0 }}
                dari {{ $pesanan->total() }} pesanan
            </small>

            {{ $pesanan->links() }}

        </div>

        <div class="mt-3">
            {{ $pesanan->links() }}
        </div>


        </div>
    </div>

</div>

@endsection

@extends('layout.admin')

@section('title', 'Tambah Produk')
@section('subtitle', 'Isi formulir berikut untuk menambah produk baru')

@section('content')

<div class="text-start">

    <form action="{{ route('admin.desain.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        @include('admin.desain._form')

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn-custom btn-custom-primary">
                <i class="bi bi-check-lg"></i> Simpan
            </button>

            <a href="{{ route('admin.desain.index') }}"
               class="btn-custom btn-custom-secondary">
                Batal
            </a>
        </div>

    </form>

</div>

@endsection
@extends('layout.admin')
 
@section('title', 'Ubah Produk')
@section('subtitle', 'Perbarui data produk yang dipilih')
 
@section('content')
  <div class="text-start">
    <form action="{{ route('admin.desain.update', $desain->id_desain) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    @include('admin.desain._form')

    <button type="submit" class="btn-custom btn-custom-primary">
        Simpan Perubahan
    </button>

    <a href="{{ route('admin.desain.index') }}"
       class="btn-custom btn-custom-secondary">
        Batal
    </a>

</form>
  </div>
@endsection
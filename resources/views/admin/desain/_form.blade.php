
<div class="row g-3 mb-4">

    <!-- Nama Produk -->
    <div class="col-md-6">
        <label for="nama_produk" class="form-label">
            Nama Produk
        </label>

        <input
            type="text"
            name="nama_produk"
            id="nama_produk"
            class="form-control"
            placeholder="Masukkan nama produk"
            value="{{ old('nama_produk', $desain->nama_produk ?? '') }}"
            required
        >

        @error('nama_produk')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
    </div>

    <!-- Kategori -->
    <div class="col-md-6">
        <label for="id_kategori" class="form-label">
            Kategori
        </label>

        <select
            name="id_kategori"
            id="id_kategori"
            class="form-select"
            required
        >
            <option value="">-- Pilih kategori --</option>

            @foreach ($kategori as $item)
                <option
                    value="{{ $item->id_kategori }}"
                    @selected(old('id_kategori', $desain->id_kategori ?? '') == $item->id_kategori)
                >
                    {{ $item->nama_kategori }}
                </option>
            @endforeach
        </select>

        @error('id_kategori')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
    </div>

</div>

<!-- Deskripsi, Harga, dan Stok -->
<div class="row g-3 mb-4">

    <!-- Deskripsi -->
    <div class="col-md-6">
        <label for="deskripsi" class="form-label">
            Deskripsi
        </label>

        <textarea
            name="deskripsi"
            id="deskripsi"
            class="form-control"
            rows="8"
            placeholder="Masukkan deskripsi produk..."
            style="min-height: 210px; resize: vertical;"
        >{{ old('deskripsi', $desain->deskripsi ?? '') }}</textarea>

        @error('deskripsi')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
    </div>

    <!-- Harga dan Stok -->
    <div class="col-md-6">

        <div class="mb-4">
            <label for="harga" class="form-label">
                Harga
            </label>

            <input
                type="number"
                name="harga"
                id="harga"
                class="form-control"
                value="{{ old('harga', $desain->harga ?? '') }}"
                min="0"
                step="0.01"
                placeholder="Masukkan harga produk"
                required
            >

            @error('harga')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="stok" class="form-label">
                Stok
            </label>

            <input
                type="number"
                name="stok"
                id="stok"
                class="form-control"
                value="{{ old('stok', $desain->stok ?? '') }}"
                min="0"
                placeholder="Masukkan jumlah stok"
                required
            >

            @error('stok')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

    </div>

</div>

<!-- Upload Gambar Produk -->
<div class="mb-3">
    <label for="gambar_produk" class="form-label">
        Upload Gambar Produk
    </label>

    <input
        type="file"
        name="gambar_produk"
        id="gambar_produk"
        class="form-control"
        accept=".jpg,.jpeg,.png,.webp"
    >

    <small class="text-muted">
        Format gambar JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
    </small>

    @error('gambar_produk')
        <div class="text-danger mt-1">
            {{ $message }}
        </div>
    @enderror

    @if (!empty($desain->gambar_desain))
        <div class="mt-3">
            <p>Gambar saat ini:</p>

            <img
                src="{{ asset('storage/' . $desain->gambar_desain) }}"
                width="120"
                alt="Gambar produk"
                style="border-radius: 10px;"
            >
        </div>
    @endif
</div>
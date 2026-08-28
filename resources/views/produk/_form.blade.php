@if ($errors->any())
    <div class="alert alert-error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ $action }}" method="POST" class="product-form">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="form-group">
        <label for="nama_produk">Nama produk</label>
        <input id="nama_produk" name="nama_produk" type="text" maxlength="100" required
               value="{{ old('nama_produk', $produk->nama_produk ?? '') }}">
    </div>
    <div class="form-group">
        <label for="kategori">Kategori</label>
        <input id="kategori" name="kategori" type="text" maxlength="50" required
               value="{{ old('kategori', $produk->kategori ?? '') }}">
    </div>
    <div class="form-row">
        <div class="form-group">
            <label for="harga">Harga (Rp)</label>
            <input id="harga" name="harga" type="number" min="0" required
                   value="{{ old('harga', $produk->harga ?? 0) }}">
        </div>
        <div class="form-group">
            <label for="stok">Stok</label>
            <input id="stok" name="stok" type="number" min="0" required
                   value="{{ old('stok', $produk->stok ?? 0) }}">
        </div>
    </div>
    <div class="form-actions">
        <button class="button" type="submit">{{ $submitLabel }}</button>
        <a class="button button-secondary" href="{{ route('katalog.index') }}">Batal</a>
    </div>
</form>

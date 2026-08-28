@extends('layouts.app')

@section('title', 'Edit Data Produk')

@section('content')

<div class="card">

    <h2>Edit Data Produk (ID: {{ $produk->id }})</h2>

    @if ($errors->any())

        <div class="alert-danger">

            <ul style="margin: 0; padding-left: 20px;">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form action="{{ route('produk.update', $produk->id) }}" method="POST">

        @csrf

        @method('PUT')

        <div class="form-group">

            <label>Nama Produk:</label>

            <input
                type="text"
                name="nama_produk"
                class="form-control"
                value="{{ old('nama_produk', $produk->nama_produk) }}"
                required
            >

        </div>

        <div class="form-group">

            <label>Kategori:</label>

            <input
                type="text"
                name="kategori"
                class="form-control"
                value="{{ old('kategori', $produk->kategori) }}"
                required
            >

        </div>

        <div class="form-group">

            <label>Harga (Rp):</label>

            <input
                type="number"
                name="harga"
                class="form-control"
                value="{{ old('harga', $produk->harga) }}"
                required
            >

        </div>

        <div class="form-group">

            <label>Stok:</label>

            <input
                type="number"
                name="stok"
                class="form-control"
                value="{{ old('stok', $produk->stok) }}"
                required
            >

        </div>

        <div style="margin-top: 20px;">

            <button type="submit" class="btn btn-warning">
                Perbarui Produk
            </button>

            <a href="{{ route('produk.index') }}" class="btn btn-secondary">
                Batal
            </a>

        </div>

    </form>

</div>

@endsection

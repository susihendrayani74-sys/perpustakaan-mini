@extends('layouts.app')

@section('title', 'Tambah Produk Baru')

@section('content')

<div class="card">

    <h2>Tambah Produk Baru</h2>

    @if ($errors->any())

        <div class="alert-danger">

            <ul style="margin: 0; padding-left: 20px;">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form action="{{ route('produk.store') }}" method="POST">

        @csrf

        <div class="form-group">

            <label>Nama Produk:</label>

            <input
                type="text"
                name="nama_produk"
                class="form-control"
                value="{{ old('nama_produk') }}"
                required
            >

        </div>

        <div class="form-group">

            <label>Kategori:</label>

            <input
                type="text"
                name="kategori"
                class="form-control"
                value="{{ old('kategori') }}"
                required
            >

        </div>

        <div class="form-group">

            <label>Harga (Rp):</label>

            <input
                type="number"
                name="harga"
                class="form-control"
                value="{{ old('harga') }}"
                required
            >

        </div>

        <div class="form-group">

            <label>Stok Initial:</label>

            <input
                type="number"
                name="stok"
                class="form-control"
                value="{{ old('stok') }}"
                required
            >

        </div>

        <div style="margin-top: 20px;">

            <button type="submit" class="btn btn-add">
                Simpan Produk
            </button>

            <a href="{{ route('produk.index') }}" class="btn btn-secondary">
                Batal
            </a>

        </div>

    </form>

</div>

@endsection

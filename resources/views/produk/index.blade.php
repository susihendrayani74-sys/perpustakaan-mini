@extends('layouts.app')

@section('title', 'Daftar Katalog Produk')

@section('content')

<div class="card">

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">

        <h2>Daftar Katalog Produk (Eloquent CRUD)</h2>

        <a href="{{ route('produk.create') }}" class="btn btn-add">
            + Tambah Produk Baru
        </a>

    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">

        <thead>
            <tr style="background: #0284c7; text-align: left;">
                <th style="padding: 10px;">ID</th>
                <th style="padding: 10px;">Nama Produk</th>
                <th style="padding: 10px;">Kategori</th>
                <th style="padding: 10px;">Harga (Rp)</th>
                <th style="padding: 10px;">Stok</th>
                <th style="padding: 10px;">Aksi</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($produks as $item)

                <tr style="border-bottom: 1px solid #334155;">

                    <td style="padding: 10px;">
                        {{ $item->id }}
                    </td>

                    <td style="padding: 10px;">
                        {{ $item->nama_produk }}
                    </td>

                    <td style="padding: 10px;">
                        {{ $item->kategori }}
                    </td>

                    <td style="padding: 10px;">
                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                    </td>

                    <td style="padding: 10px;">

                        @if($item->stok < 5)

                            <span style="background: #ef4444; color: white; padding: 3px 8px; border-radius: 4px; font-size: 11px;">
                                Stok Kritis ({{ $item->stok }})
                            </span>

                        @else

                            <span style="background: #10b981; color: black; padding: 3px 8px; border-radius: 4px; font-size: 11px;">
                                Aman ({{ $item->stok }})
                            </span>

                        @endif

                    </td>

                    <td style="padding: 10px; display: flex; gap: 5px;">

                        <a href="{{ route('produk.edit', $item->id) }}"
                           class="btn btn-warning">
                            Edit
                        </a>

                        <form
                            action="{{ route('produk.destroy', $item->id) }}"
                            method="POST"
                            style="margin: 0;"
                            onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                        >

                            @csrf

                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                Hapus
                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6" style="padding: 15px; text-align: center;">
                        Data produk kosong di database Supabase.
                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection

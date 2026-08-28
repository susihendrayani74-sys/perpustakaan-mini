<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    // READ: Menampilkan seluruh daftar produk
    public function index()
    {
        $produks = Produk::orderBy('id', 'asc')->get();
        return view('produk.index', compact('produks'));
    }

    // CREATE: Menampilkan form tambah produk baru
    public function create()
    {
    return view('produk.create');
    }

    // STORE: Menyimpan data dari form ke Supabase PgSQL
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        Produk::create($request->all());

        return redirect()->route('produk.index')->with('success', 'Produk
baru berhasil ditambahkan ke Supabase!');
    }
    // EDIT: Menampilkan form edit produk berdasarkan ID
    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        return view('produk.edit', compact('produk'));
    }

    // UPDATE: Memperbarui data produk ke Supabase PgSQL
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
    ]);

    $produk = Produk::findOrFail($id);
    $produk->update($request->all());

    return redirect()->route('produk.index')->with('success', 'Data
produk berhasil diperbarui!');
    }
        // DELETE: Menghapus data produk dari Supabase PgSQL
        public function destroy($id)
    {
            $produk = Produk::findOrFail($id);
            $produk->delete();

            return redirect()->route('produk.index')->with('success', 'Produk
berhasil dihapus dari Supabase!');
    }
}

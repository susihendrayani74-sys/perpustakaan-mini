<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QueryBuilderController extends Controller
{
    public function index()
    {
        // 1. Mengambil seluruh data produk dari Supabase PgSQL
        $allProduk = DB::table('produks')
                ->orderBy('id', 'asc')
                ->get();

        // 2. Kueri Filtering (Where)
        $elektronik = DB::table('produks')
                ->where('kategori', 'Elektronik')
                ->get();

         // 3. Kueri Agregat (Hitung Total Stok & Rata-rata Harga Produk)
        $totalStok = DB::table('produks')->sum('stok');
        $avgHarga = DB::table('produks')->avg('harga');

        return view('querybuilder.index', [
            'produks' => $allProduk,
            'elektronik' => $elektronik,
            'totalStok' => $totalStok,
            'avgHarga' => $avgHarga
        ]);
    }
}

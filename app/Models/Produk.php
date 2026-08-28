<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    // Menentukan nama tabel di Supabase PgSQL
    protected $table = 'produks';

    // Primary Key tabel
    protected $primaryKey = 'id';

    // Properti $fillable disesuaikan persis dengan kolom tabel produks di Supabase
    protected $fillable = [
        'nama_produk',
        'kategori',
        'harga',
        'stok'
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    //protected $table = 'peminjaman';
    protected $table = 'peminjaman';
    protected $fillable = ['murid_id', 'buku_id', 'tgl_pinjam', 'tgl_kembali', 'status'];
    public function murid()
    {
        return $this->belongsTo(Murid::class);
    }
    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }
}

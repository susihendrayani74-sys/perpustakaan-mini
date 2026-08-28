<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Murid extends Model
{
    protected $table = 'murid';
    protected $fillable = ['nis', 'nama_murid', 'kelas'];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }
}

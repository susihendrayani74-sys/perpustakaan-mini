<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class ProfilController extends Controller
{
    public function show($id = 1)
    {

        // Simulasi data siswa
        $nama = "Ahmad Rizki";
        $kelas = "XII PPLG 1";

        // Mengirimkan data ke view 'profil'
        return view('profil', [
            'idSiswa' => $id,
            'namaSiswa' => $nama,
            'kelas' => $kelas
        ]);
    }
}

<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class HomeController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }
    public function info()
    {
        return response()->json([
            'aplikasi' => 'Sistem Informasi PPLG',
            'versi' => '12.0',
            'status' => 'Aktif'
        ]);
    }
}

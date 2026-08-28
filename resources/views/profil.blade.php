@extends('layouts.app')

@section('title', 'Profil Siswa')

@section('styles')
    <style>
        body { font-family: sans-serif; background: #0f172a; color: #f8fafc; padding: 40px; }
        .card { background: #1e293b; padding: 25px; border-radius: 10px; }
        .width: 350px; border: 1px solid #334155; }
        h2 { color: #38bdf8; margin-top: 0; }
        .btn { display: inline-block; margin-top: 15px; padding: 8px 15px;
background: #0284c7; color: white; text-decoration: none; border-radius:
5px; }
    </style>
@endsection

@section('content')
    <div class="card">
        <h2>Profil Peserta Didik</h2>
        <p><strong>ID Siswa:</strong> {{ $idSiswa }}</p>
        <p><strong>Nama:</strong> {{ $namaSiswa }}</p>
        <p><strong>Kelas:</strong> {{ $kelas }}</p>
        <a href="{{ route('dashboard') }}" class="btn">Kembali ke Beranda</a>
    </div>
@endsection

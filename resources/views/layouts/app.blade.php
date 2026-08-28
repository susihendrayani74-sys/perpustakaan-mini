<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Produk Laravel 12')</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana,
sans-serif; margin: 0; background-color: #0f172a; color: #f8fafc; }
        nav { background: #1e293b; padding: 15px 30px; border-bottom: 1px
solid #334155; display: flex; justify-content: space-between; align-items:
center; }
        nav a { color: #38bdf8; text-decoration: none; margin-right: 15px;
font-weight: bold; }
        .container { padding: 30px; max-width: 1000px; margin: 0 auto; }
        footer { background: #1e293b; text-align: center; padding: 15px;
border-top: 1px solid #334155; margin-top: 40px; color: #94a3b8; font-size:
14px; }
        .card { background: #1e293b; border: 1px solid #334155;
border-radius: 8px; padding: 20px; margin-bottom: 20px; }
        .badge { background: #10b981; color: #000; padding: 4px 8px;
border-radius: 4px; font-size: 12px; font-weight: bold; }
        .btn { padding: 8px 14px; border-radius: 4px; text-decoration:
none; color: white; font-size: 13px; font-weight: bold; display:
inline-block; border: none; cursor: pointer; }
        .btn-add { background: #0284c7; }
        .btn-warning { background: #f59e0b; color: black; }
        .btn-danger { background: #ef4444; }
        .btn-secondary { background: #64748b; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; color:
#38bdf8; font-weight: bold; }
        .form-control { width: 100%; padding: 10px; border-radius: 6px;
border: 1px solid #334155; background: #0f172a; color: white; box-sizing:
border-box; }
        .alert-success { background: #059669; color: white; padding: 12px;
border-radius: 6px; margin-bottom: 15px; }
        .alert-danger { background: #dc2626; color: white; padding: 12px;
border-radius: 6px; margin-bottom: 15px; }
    </style>
</head>
<body>

    <nav>
        <div>
            <strong>Laravel 12 Katalog Produk</strong>
        </div>
        <div>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('qb.index') }}">QB Produk</a>
            <a href="{{ route('produk.index') }}">Eloquent CRUD Produk</a>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <footer>
        <p>(c) 2026 Konsentrasi Keahlian PPLG SMK - Powered by Laravel 12 &
Supabase PgSQL</p>
    </footer>
    
</body>
</html>

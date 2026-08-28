<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QueryBuilderController;
use App\Http\Controllers\ProdukController;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/qb-produk', [QueryBuilderController::class, 'index'])
    ->name('qb.index');

// Rute CRUD Eloquent ORM Terintegrasi

Route::get('/produk', [ProdukController::class, 'index'])
    ->name('produk.index');

Route::get('/produk/create', [ProdukController::class, 'create'])
    ->name('produk.create');

Route::post('/produk', [ProdukController::class, 'store'])
    ->name('produk.store');

Route::get('/produk/{id}/edit', [ProdukController::class, 'edit'])
    ->name('produk.edit');

Route::put('/produk/{id}', [ProdukController::class, 'update'])
    ->name('produk.update');

Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])
    ->name('produk.destroy');

// Rute resource CRUD
// Route::resource('/produk', ProdukController::class);

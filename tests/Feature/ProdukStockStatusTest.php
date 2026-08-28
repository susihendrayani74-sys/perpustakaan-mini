<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ProdukStockStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_katalog_menampilkan_status_stok_dengan_benar(): void
    {
        DB::table('produks')->insert([
            [
                'nama_produk' => 'Produk Habis',
                'kategori' => 'Uji',
                'harga' => 1000,
                'stok' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_produk' => 'Produk Menipis',
                'kategori' => 'Uji',
                'harga' => 1000,
                'stok' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_produk' => 'Produk Banyak',
                'kategori' => 'Uji',
                'harga' => 1000,
                'stok' => 6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $this->get(route('katalog.index'))
            ->assertOk()
            ->assertSee('Habis - 0 pcs')
            ->assertSee('Menipis - 5 pcs')
            ->assertSee('Banyak - 6 pcs');
    }
}

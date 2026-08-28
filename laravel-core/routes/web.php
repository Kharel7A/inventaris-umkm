<?php
// Menggunakan class Route tiruan dari index.php agar tidak memicu error class not found
use \Route as LaravelRoute;
use App\Http\Controllers\ProductController;

// Jalur halaman utama untuk melihat daftar produk
LaravelRoute::get('/', [ProductController::class, 'index'])->name('products.index');

// Jalur untuk memproses tambah produk baru
LaravelRoute::post('/products', [ProductController::class, 'store'])->name('products.store');

// Jalur untuk menghapus produk berdasarkan ID
LaravelRoute::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

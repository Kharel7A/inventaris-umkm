<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController {
    // Menampilkan halaman daftar produk
    public function index() {
        $products = DB::table('products')->orderBy('id', 'desc')->get();
        return view('products.index', compact('products'));
    }

    // Memproses data inputan produk baru ke database
    public function store(Request $request) {
        $request->validate([
            'nama_produk' => 'required',
            'kategori' => 'required',
            'stok' => 'required|numeric',
            'harga' => 'required|numeric',
        ]);

        DB::table('products')->insert([
            'nama_produk' => $request->nama_produk,
            'kategori' => $request->kategori,
            'stok' => $request->stok,
            'harga' => $request->harga,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('products.index');
    }

    // Menghapus data produk berdasarkan ID
    public function destroy($id) {
        DB::table('products')->where('id', $id)->delete();
        return redirect()->route('products.index');
    }
}

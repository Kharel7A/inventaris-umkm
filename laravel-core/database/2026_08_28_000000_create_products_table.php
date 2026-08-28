<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    // Membuat struktur tabel produk saat migrasi dijalankan
    public function up(): void {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nama_produk');
            $table->string('kategori');
            $table->integer('stok');
            $table->decimal('harga', 10, 2);
            $table->timestamps(); // Otomatis membuat kolom created_at dan updated_at
        });
    }

    // Menghapus tabel produk jika migrasi dibatalkan (rollback)
    public function down(): void {
        Schema::dropIfExists('products');
    }
};

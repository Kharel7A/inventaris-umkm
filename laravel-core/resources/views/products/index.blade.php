<!DOCTYPE html>
<html lang="id">
<head>
<link rel="icon" type="image/png" href="/inventaris-umkm/favicon.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMKM K.A</title>
    <!-- Tailwind CSS CDN agar tampilan otomatis rapi dan modern -->
    <script src="https://jsdelivr.net"></script>
</head>
<body class="bg-gray-50 p-6">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded-xl shadow">
        <h1 class="text-xl font-bold mb-4 text-gray-800">Sistem Inventaris Produk UMKM Kharel Akbar, A.Md. Kom</h1>
        
        <!-- Form Tambah Produk -->
        <form action="/inventaris-umkm/products" method="POST" class="mb-6 grid grid-cols-2 gap-3">
            <input type="text" name="nama_produk" placeholder="Nama Produk" class="border p-2 rounded" required>
            <input type="text" name="kategori" placeholder="Kategori" class="border p-2 rounded" required>
            <input type="number" name="stok" placeholder="Stok" class="border p-2 rounded" required>
            <input type="number" name="harga" placeholder="Harga" class="border p-2 rounded" required>
            <button type="submit" class="bg-indigo-600 text-white p-2 rounded col-span-2 font-semibold hover:bg-indigo-700">Simpan Produk</button>
        </form>

        <!-- Tabel Daftar Produk -->
        <table class="w-full border">
            <thead>
                <tr class="bg-gray-100 text-left text-sm">
                    <th class="p-3 border">Nama</th>
                    <th class="p-3 border">Kategori</th>
                    <th class="p-3 border">Stok</th>
                    <th class="p-3 border">Harga</th>
                    <th class="p-3 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($products)): ?>
                    <?php foreach($products as $product): ?>
                    <tr class="text-sm border-b">
                        <td class="p-3 border"><?php echo htmlspecialchars($product->nama_produk); ?></td>
                        <td class="p-3 border"><?php echo htmlspecialchars($product->kategori); ?></td>
                        <td class="p-3 border"><?php echo htmlspecialchars($product->stok); ?></td>
                        <td class="p-3 border">Rp <?php echo number_format($product->harga, 0, ',', '.'); ?></td>
                        <td class="p-3 border">
                            <!-- Tombol Hapus -->
                            <form action="/inventaris-umkm/products/<?php echo $product->id; ?>" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="text-red-600 font-medium hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="p-3 text-center text-gray-500">Belum ada data produk.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

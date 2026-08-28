<?php

define('LARAVEL_START', microtime(true));

// 1. Inisialisasi koneksi database dari file .env
if (file_exists(__DIR__.'/laravel-core/.env')) {
    $env = parse_ini_file(__DIR__.'/laravel-core/.env');
    define('DB_HOST', $env['DB_HOST'] ?? '127.0.0.1');
    define('DB_USER', $env['DB_USERNAME'] ?? 'root');
    define('DB_PASS', $env['DB_PASSWORD'] ?? '');
    define('DB_NAME', $env['DB_DATABASE'] ?? 'inventaris-umkm');
} else {
    define('DB_HOST', '127.0.0.1');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'inventaris-umkm');
}

// 2. Hubungkan ke database MySQL
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("Koneksi ke database gagal: " . $conn->connect_error);
}

// 3. Membuat kerangka class tiruan pintar (Global & Namespace) agar tidak error akibat ->name()
if (!class_exists('Route')) {
    class Route {
        public static function get($uri, $action) { return new self; }
        public static function post($uri, $action) { return new self; }
        public static function delete($uri, $action) { return new self; }
        public function name($name) { return $this; }
    }
}
// Daftarkan juga ke namespace agar aman jika dipanggil via "use Illuminate\Support\Facades\Route;"
if (!class_exists('Illuminate\Support\Facades\Route')) {
    class_alias('Route', 'Illuminate\Support\Facades\Route');
}

function route($name) { return '/inventaris-umkm/'; }
function csrf_field() { return '<input type="hidden" name="_token" value="dummy">'; }

// 4. Memanggil file logika dan rute sesuai sub-folder di layar Anda
require_once __DIR__.'/laravel-core/app/Http/Controllers/ProductController.php';
require_once __DIR__.'/laravel-core/routes/web.php';

// 5. Menjalankan logika rute halaman berdasarkan URL browser
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$project_folder = '/inventaris-umkm';

if (strpos($uri, $project_folder) === 0) {
    $uri = substr($uri, strlen($project_folder));
}
if ($uri == '' || $uri == '/') { $uri = '/'; }

$method = $_SERVER['REQUEST_METHOD'];

// Handler Halaman Utama (Daftar Produk)
if ($uri == '/' && $method == 'GET') {
    $result = $conn->query("SELECT * FROM products ORDER BY id DESC");
    $products = [];
    if ($result) {
        while ($row = $result->fetch_object()) { $products[] = $row; }
    }
    
    // Memanggil file tampilan antarmuka sesuai sub-folder resources Anda
    include __DIR__.'/laravel-core/resources/views/products/index.blade.php';
} 
// Handler Tambah Produk
elseif ($uri == '/products' && $method == 'POST') {
    $nama = $_POST['nama_produk'] ?? '';
    $kategori = $_POST['kategori'] ?? '';
    $stok = (int)($_POST['stok'] ?? 0);
    $harga = (float)($_POST['harga'] ?? 0);
    
    $stmt = $conn->prepare("INSERT INTO products (nama_produk, kategori, stok, harga, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())");
    $stmt->bind_param("ssid", $nama, $kategori, $stok, $harga);
    $stmt->execute();
    
    header('Location: ' . $project_folder . '/');
} 
// Handler Hapus Produk
elseif (strpos($uri, '/products/') === 0 && isset($_POST['_method']) && $_POST['_method'] == 'DELETE') {
    $parts = explode('/', $uri);
    $id = (int)end($parts);
    
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    header('Location: ' . $project_folder . '/');
} else {
    header('Location: ' . $project_folder . '/');
}

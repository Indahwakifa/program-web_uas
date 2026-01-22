<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/layout/header.php';

if (!isset($_SESSION['login'])) {
    header("Location: auth/login.php");
    exit;
}

$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'user';
$username = isset($_SESSION['username']) ? $_SESSION['username'] : '';
?>

<div class="row mb-3">
    <div class="col-12">
        <h2 class="h4">Dashboard</h2>
        <p class="text-muted mb-0">
            Selamat datang, <strong><?= htmlspecialchars($username); ?></strong>
            (role: <strong><?= htmlspecialchars($role); ?></strong>)
        </p>
    </div>
</div>

<div class="row g-3">
    <?php if ($role === 'admin'): ?>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Kelola Produk</h5>
                    <p class="card-text small text-muted">Tambah, ubah, dan hapus data produk makanan di toko online.</p>
                    <div class="mt-auto d-flex gap-2">
                        <a href="produk/index.php" class="btn btn-primary btn-sm">Lihat Data Produk</a>
                        <a href="produk/tambah.php" class="btn btn-outline-primary btn-sm">Tambah Produk</a>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Belanja Produk</h5>
                    <p class="card-text small text-muted">Lihat daftar produk makanan dan lakukan pembelian.</p>
                    <div class="mt-auto">
                        <a href="produk/index.php" class="btn btn-success btn-sm">Lihat &amp; Beli Produk</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card h-100 border-0 bg-light">
            <div class="card-body d-flex flex-column justify-content-center">
                <p class="mb-1 small text-muted">Gunakan menu di atas atau navigasi untuk mengelola data / melakukan pembelian.</p>
                <p class="mb-0 small text-muted">Anda dapat logout melalui tombol di pojok kanan atas.</p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>

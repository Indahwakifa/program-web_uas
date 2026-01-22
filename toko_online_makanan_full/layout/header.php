<?php
// dari folder layout/, config.php ada satu level di atas (root project)
require_once __DIR__ . '/../config.php';

// proteksi login
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Toko Online Produk Makanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../asset/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <?php
            $isUser = isset($_SESSION['role']) && $_SESSION['role'] === 'user';
            // gunakan URL absolut supaya konsisten dari halaman manapun
            $brandHref = $isUser
                ? '/toko_online_makanan_full/views/produk/index.php'
                : '/toko_online_makanan_full/dasboard.php';
        ?>
        <a class="navbar-brand" href="<?= $brandHref; ?>">Toko Makanan</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <?php
                        $isUser = isset($_SESSION['role']) && $_SESSION['role'] === 'user';
                        $menuDashboard = $isUser ? 'Pesanan Saya' : 'Dashboard';
                        // admin: arahkan ke dashboard utama dengan URL absolut
                        $menuHref = $isUser
                            ? '/toko_online_makanan_full/views/pesanan/index.php'
                            : '/toko_online_makanan_full/dasboard.php';
                    ?>
                    <a class="nav-link" href="<?= $menuHref; ?>"><?= $menuDashboard; ?></a>
                </li>
                <li class="nav-item"><a class="nav-link" href="/toko_online_makanan_full/views/produk/index.php">Produk</a></li>
	                <?php if (!$isUser): ?>
	                <li class="nav-item"><a class="nav-link" href="/toko_online_makanan_full/views/pesanan/admin.php">Pesanan</a></li>
	                <?php endif; ?>
            </ul>
            <span class="navbar-text me-2 d-none d-sm-inline">
	                <?php
	                	 $displayName = $_SESSION['username'] ?? '';
	                ?>
	                <?= htmlspecialchars($displayName); ?>
	            </span>
	            <a href="/toko_online_makanan_full/views/auth/profile.php" class="btn btn-outline-light btn-sm me-2">Profil</a>
	            <a href="/toko_online_makanan_full/views/auth/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container my-4">

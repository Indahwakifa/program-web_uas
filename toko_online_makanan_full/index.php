<?php
require_once 'config.php';
?>

<?php if (!isset($_SESSION['login'])): ?>
<!DOCTYPE html>
<html lang="id">
<head>
	 <meta charset="UTF-8">
	 <meta name="viewport" content="width=device-width, initial-scale=1">
	 <title>Beranda - Toko Online Produk Makanan</title>
	 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height:100vh;">

<div class="container">
	 <div class="row justify-content-center">
	 	 <div class="col-12 col-lg-8">
	 	 	 <div class="card shadow-sm border-0">
	 	 	 	 <div class="row g-0">
	 	 	 	 	 <div class="col-12 col-md-6 p-4 d-flex flex-column">
	 	 	 	 	 	 <h1 class="h3 mb-3">Toko Online Produk Makanan</h1>
	 	 	 	 	 	 <p class="text-muted small mb-3">
	 	 	 	 	 	 	 Aplikasi sederhana untuk memanajemen dan membeli produk makanan secara online.
	 	 	 	 	 	 </p>
	 	 	 	 	 	 <ul class="small mb-4">
	 	 	 	 	 	 	 <li>Login sebagai <strong>admin</strong> untuk mengelola produk (CRUD, pencarian, pagination).</li>
	 	 	 	 	 	 	 <li>Login sebagai <strong>user</strong> untuk melihat dan membeli produk.</li>
	 	 	 	 	 	 </ul>
	 	 	 	 	 	 <div class="mt-auto d-flex flex-wrap gap-2">
	 	 	 	 	 	 	 <a href="views/auth/login.php" class="btn btn-primary">Login untuk Belanja</a>
	 	 	 	 	 	 </div>
	 	 	 	 	 </div>
	 	 	 	 	 <div class="col-12 col-md-6 bg-primary text-white p-4 d-flex flex-column justify-content-center">
	 	 	 	 	 	 <h2 class="h4 mb-3">Project UAS / Praktikum</h2>
	 	 	 	 	 	 <p class="small mb-2">Fitur yang disediakan:</p>
	 	 	 	 	 	 <ul class="small mb-3">
	 	 	 	 	 	 	 <li>OOP &amp; modular dengan model dan core Database</li>
	 	 	 	 	 	 	 <li>Routing dengan .htaccess</li>
	 	 	 	 	 	 	 <li>Login dengan role admin &amp; user</li>
	 	 	 	 	 	 	 <li>CRUD, filter pencarian, dan pagination</li>
	 	 	 	 	 	 	 <li>Desain responsive (mobile first) menggunakan Bootstrap</li>
	 	 	 	 	 	 </ul>
	 	 	 	 	 	 <p class="small mb-0">Silakan login untuk mulai menggunakan aplikasi.</p>
	 	 	 	 	 </div>
	 	 	 	 </div>
	 	 	 </div>
	 	 </div>
	 </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php else: ?>
<?php
// jika sudah login, arahkan ke dashboard utama
header("Location: dasboard.php");
exit;
?>
<?php endif; ?>

<?php
// header berada di folder layout di root project
require_once __DIR__ . '/../../layout/header.php';
require_once __DIR__ . '/../../app/models/Produk.php';

// hanya admin yang boleh edit
if (isset($_SESSION['role']) && $_SESSION['role'] !== 'admin') {
	 header('Location: index.php');
	 exit;
}

$produk = new Produk();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$data = $produk->find($id);

if (!$data) {
	 echo '<div class="alert alert-warning">Data tidak ditemukan.</div>';
	 require_once __DIR__ . '/../../layout/footer.php';
	 exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	 $nama  = trim($_POST['nama_produk']);
	 $harga = (int)$_POST['harga'];
	 $stok  = (int)$_POST['stok'];

	 if ($nama === '' || $harga <= 0 || $stok < 0) {
	 	 $error = 'Harap isi data dengan benar.';
	 } else {
	 	 if ($produk->ubah($id, $nama, $harga, $stok)) {
	 	 	 header('Location: index.php');
	 	 	 exit;
	 	 } else {
	 	 	 $error = 'Gagal mengubah data.';
	 	 }
	 }
}
?>

<div class="row justify-content-center">
	 <div class="col-12 col-md-6 col-lg-4">
	 	 <h2 class="h4 mb-3">Edit Produk</h2>
	 	 <?php if ($error): ?>
	 	 	 <div class="alert alert-danger py-2"><?php echo $error; ?></div>
	 	 <?php endif; ?>
	 	 <form method="post" autocomplete="off">
	 	 	 <div class="mb-3">
	 	 	 	 <label class="form-label">Nama Produk</label>
	 	 	 	 <input type="text" name="nama_produk" class="form-control" required value="<?= htmlspecialchars($data['nama_produk']); ?>">
	 	 	 </div>
	 	 	 <div class="mb-3">
	 	 	 	 <label class="form-label">Harga</label>
	 	 	 	 <input type="number" name="harga" class="form-control" min="0" required value="<?= (int)$data['harga']; ?>">
	 	 	 </div>
	 	 	 <div class="mb-3">
	 	 	 	 <label class="form-label">Stok</label>
	 	 	 	 <input type="number" name="stok" class="form-control" min="0" required value="<?= (int)$data['stok']; ?>">
	 	 	 </div>
	 	 	 <div class="d-flex justify-content-between">
	 	 	 	 <a href="index.php" class="btn btn-secondary">Kembali</a>
	 	 	 	 <button type="submit" class="btn btn-primary">Update</button>
	 	 	 </div>
	 	 </form>
	 </div>
</div>

<?php require_once __DIR__ . '/../../layout/footer.php'; ?>


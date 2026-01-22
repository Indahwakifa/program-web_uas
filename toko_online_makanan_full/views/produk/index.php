<?php
// header.php berada di folder layout/ di root project
require_once __DIR__ . '/../../layout/header.php';
require_once __DIR__ . '/../../app/models/Produk.php';

$p = new Produk();

// role user/admin
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'user';

// pencarian
$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';

// pagination
$page  = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 5;
$offset = ($page - 1) * $limit;

$totalItems = $p->countAll($keyword);
$totalPages = $totalItems > 0 ? (int)ceil($totalItems / $limit) : 1;

$result = $p->all($limit, $offset, $keyword);
$data = [];
if ($result) {
	 while ($row = mysqli_fetch_assoc($result)) {
	 	 $data[] = $row;
	 }
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
	 <h2 class="h4 mb-0">
	 	 <?= $role === 'admin' ? 'Kelola Produk' : 'Daftar Produk'; ?>
	 </h2>
	 <?php if ($role === 'admin'): ?>
	 	 <a href="/toko_online_makanan_full/produk/tambah.php" class="btn btn-sm btn-primary">+ Tambah Produk</a>
	 <?php endif; ?>
</div>

<form class="row g-2 mb-3" method="get">
	 <div class="col-8 col-sm-6 col-md-4">
	 	 <input type="text" name="q" value="<?= htmlspecialchars($keyword); ?>" class="form-control" placeholder="Cari nama produk...">
	 </div>
	 <div class="col-auto">
	 	 <button class="btn btn-outline-secondary" type="submit">Cari</button>
	 </div>
</form>

<div class="table-responsive">
	 <table class="table table-striped table-hover align-middle">
	 	 <thead class="table-light">
	 	 	 <tr>
	 	 	 	 <th>Nama</th>
	 	 	 	 <th>Harga</th>
	 	 	 	 <th>Stok</th>
	 	 	 	 <th width="150"><?= $role === 'admin' ? 'Aksi' : 'Beli'; ?></th>
	 	 	 </tr>
	 	 </thead>
	 	 <tbody>
	 	 	 <?php if (empty($data)): ?>
	 	 	 	 <tr>
	 	 	 	 	 <td colspan="4" class="text-center text-muted">Belum ada data produk.</td>
	 	 	 	 </tr>
	 	 	 <?php else: ?>
	 	 	 	 <?php foreach ($data as $d): ?>
	 	 	 	 <tr>
	 	 	 	 	 <td><?= htmlspecialchars($d['nama_produk']); ?></td>
	 	 	 	 	 <td>Rp <?= number_format($d['harga'], 0, ',', '.'); ?></td>
	 	 	 	 	 <td><?= (int)$d['stok']; ?></td>
	 	 	 	 	 <td>
	 	 	 	 	 	 <?php if ($role === 'admin'): ?>
	 	 	 	 	 	 	 <a href="/toko_online_makanan_full/views/produk/edit.php?id=<?= $d['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
	 	 	 	 	 	 	 <a href="/toko_online_makanan_full/views/produk/hapus.php?id=<?= $d['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?');">Hapus</a>
	 	 	 	 	 	 <?php else: ?>
	 	 	 	 	 	 	 <a href="/toko_online_makanan_full/views/produk/beli.php?id=<?= $d['id']; ?>" class="btn btn-sm btn-success">Beli</a>
	 	 	 	 	 	 <?php endif; ?>
	 	 	 	 	 </td>
	 	 	 	 </tr>
	 	 	 	 <?php endforeach; ?>
	 	 	 <?php endif; ?>
	 	 </tbody>
	 </table>
</div>

<?php if ($totalPages > 1): ?>
<nav aria-label="Page navigation">
	 <ul class="pagination pagination-sm">
	 	 <?php for ($i = 1; $i <= $totalPages; $i++): ?>
	 	 	 <?php
	 	 	 	 $params = ['page' => $i];
	 	 	 	 if ($keyword !== '') $params['q'] = $keyword;
	 	 	 	 $url = '?' . http_build_query($params);
	 	 	 ?>
	 	 	 <li class="page-item <?= $i === $page ? 'active' : ''; ?>">
	 	 	 	 <a class="page-link" href="<?= $url; ?>"><?= $i; ?></a>
	 	 	 </li>
	 	 <?php endfor; ?>
	 </ul>
</nav>
<?php endif; ?>

<?php require_once __DIR__ . '/../../layout/footer.php'; ?>

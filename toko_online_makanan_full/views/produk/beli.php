<?php
// header berada di folder layout di root project
require_once __DIR__ . '/../../layout/header.php';
require_once __DIR__ . '/../../app/models/Produk.php';

// halaman pembelian hanya untuk user biasa, tapi jika admin akses tetap boleh sebagai demo
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'user';

$produkModel = new Produk();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$produk = $produkModel->find($id);

if (!$produk) {
    echo '<div class="alert alert-warning">Produk tidak ditemukan.</div>';
    require_once __DIR__ . '/../../layout/footer.php';
    exit;
}

$qty = 1;
$total = $produk['harga'];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qty = max(1, (int)$_POST['qty']);
    $total = $qty * (int)$produk['harga'];
    // simpan ke tabel transaksi sebagai riwayat pesanan
    global $conn;
    $userId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
    if ($userId > 0) {
        $stmt = mysqli_prepare($conn, "INSERT INTO transaksi (user_id, produk_id, qty, total, status) VALUES (?,?,?,?, 'diproses')");
        if ($stmt) {
            $pid = (int)$produk['id'];
            mysqli_stmt_bind_param($stmt, 'iiii', $userId, $pid, $qty, $total);
            mysqli_stmt_execute($stmt);
        }
    }
    $success = true;
}
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-6 col-lg-5">
        <h2 class="h4 mb-3">Pembelian Produk</h2>

        <?php if ($success): ?>
            <div class="alert alert-success">
                Terima kasih, pembelian berhasil disimulasikan.<br>
                Produk: <strong><?= htmlspecialchars($produk['nama_produk']); ?></strong><br>
                Jumlah: <strong><?= (int)$qty; ?></strong><br>
                Total bayar: <strong>Rp <?= number_format($total, 0, ',', '.'); ?></strong>
            </div>
        <?php endif; ?>

        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title mb-1"><?= htmlspecialchars($produk['nama_produk']); ?></h5>
                <p class="mb-1 small text-muted">Harga: Rp <?= number_format($produk['harga'], 0, ',', '.'); ?></p>
                <p class="mb-1 small text-muted">Stok tersedia: <?= (int)$produk['stok']; ?></p>
            </div>
        </div>

        <form method="post" class="mb-3">
            <div class="mb-3">
                <label class="form-label">Jumlah yang dibeli</label>
                <input type="number" name="qty" class="form-control" min="1" max="<?= (int)$produk['stok']; ?>" value="<?= (int)$qty; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Total Bayar (otomatis)</label>
                <input type="text" class="form-control" value="Rp <?= number_format($total, 0, ',', '.'); ?>" readonly>
            </div>
            <div class="d-flex justify-content-between">
                <a href="index.php" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-success">Konfirmasi Beli</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../layout/footer.php'; ?>

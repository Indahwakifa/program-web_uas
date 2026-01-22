<?php
require_once __DIR__ . '/../../layout/header.php';

// Halaman ini khusus untuk role user
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header('Location: ../dashboard.php');
    exit;
}

$userId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;

$pesanan = [];
if ($userId > 0) {
    // gunakan koneksi global dari config.php (sudah di-include di header)
    global $conn;
    $sql = "SELECT t.*, p.nama_produk, p.harga
            FROM transaksi t
            JOIN produk p ON p.id = t.produk_id
            WHERE t.user_id = ?
            ORDER BY t.created_at DESC";
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'i', $userId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        while ($row = mysqli_fetch_assoc($result)) {
            $pesanan[] = $row;
        }
    }
}
?>

<h2 class="h4 mb-3">Pesanan Saya</h2>
<p class="text-muted small mb-3">Daftar riwayat pembelian yang pernah Anda lakukan.</p>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>Waktu</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($pesanan)): ?>
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada pesanan.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($pesanan as $ps): ?>
                    <tr>
                        <td><?= htmlspecialchars($ps['created_at']); ?></td>
                        <td><?= htmlspecialchars($ps['nama_produk']); ?></td>
                        <td><?= (int)$ps['qty']; ?></td>
                        <td>Rp <?= number_format($ps['total'], 0, ',', '.'); ?></td>
                        <?php $status = isset($ps['status']) && $ps['status'] !== '' ? $ps['status'] : 'diproses'; ?>
                        <td><?= htmlspecialchars($status); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../../layout/footer.php'; ?>

<?php
require_once __DIR__ . '/../../layout/header.php';

// Halaman ini khusus admin untuk memantau semua pesanan dan mengubah status
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../dashboard.php');
    exit;
}

// proses update status jika ada submit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $id = (int)$_POST['id'];
    $status = $_POST['status'] ?? 'diproses';
    if (in_array($status, ['diproses','dikirim','selesai'], true)) {
        global $conn;
        $stmt = mysqli_prepare($conn, "UPDATE transaksi SET status = ? WHERE id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'si', $status, $id);
            mysqli_stmt_execute($stmt);
        }
    }
}

$pesanan = [];

// ambil semua pesanan join user & produk
global $conn;
$sql = "SELECT t.*, u.username, p.nama_produk
        FROM transaksi t
        JOIN users u ON u.id = t.user_id
        JOIN produk p ON p.id = t.produk_id
        ORDER BY t.created_at DESC";
$result = mysqli_query($conn, $sql);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $pesanan[] = $row;
    }
}
?>

<h2 class="h4 mb-3">Daftar Pesanan Pelanggan</h2>
<p class="text-muted small mb-3">Kelola status pesanan yang masuk dari user.</p>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>Waktu</th>
                <th>User</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($pesanan)): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted">Belum ada pesanan.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($pesanan as $ps): ?>
                    <tr>
                        <td><?= htmlspecialchars($ps['created_at']); ?></td>
                        <td><?= htmlspecialchars($ps['username']); ?></td>
                        <td><?= htmlspecialchars($ps['nama_produk']); ?></td>
                        <td><?= (int)$ps['qty']; ?></td>
                        <td>Rp <?= number_format($ps['total'], 0, ',', '.'); ?></td>
                        <?php $status = isset($ps['status']) && $ps['status'] !== '' ? $ps['status'] : 'diproses'; ?>
                        <td>
                            <span class="badge bg-
                                <?php
                                    if ($status === 'diproses') echo 'warning';
                                    elseif ($status === 'dikirim') echo 'info';
                                    else echo 'success';
                                ?>
                            ">
                                <?= htmlspecialchars($status); ?>
                            </span>
                        </td>
                        <td>
                            <form method="post" class="d-flex gap-1 align-items-center">
                                <input type="hidden" name="id" value="<?= (int)$ps['id']; ?>">
                                <select name="status" class="form-select form-select-sm" style="width:auto;">
                                    <option value="diproses" <?= $status==='diproses'?'selected':''; ?>>diproses</option>
                                    <option value="dikirim" <?= $status==='dikirim'?'selected':''; ?>>dikirim</option>
                                    <option value="selesai" <?= $status==='selesai'?'selected':''; ?>>selesai</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-sm btn-primary">Simpan</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../../layout/footer.php'; ?>

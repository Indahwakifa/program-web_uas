<?php
require_once __DIR__ . '/../../config.php';

if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

$userId = (int)($_SESSION['user_id'] ?? 0);
if ($userId <= 0) {
    header('Location: login.php');
    exit;
}

// ambil data user saat ini
global $conn;
$stmt = mysqli_prepare($conn, 'SELECT username, full_name, photo, role FROM users WHERE id = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 'i', $userId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    header('Location: login.php');
    exit;
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $photoPath = $user['photo'];

    // handle upload foto jika ada
    if (!empty($_FILES['photo']['name'])) {
        $uploadDir = __DIR__ . '/../../asset/profile';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $safeName = 'user_' . $userId . '_' . time() . '.' . $ext;
        $destPath = $uploadDir . '/' . $safeName;

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $destPath)) {
            // simpan path relatif dari root project
            $photoPath = 'asset/profile/' . $safeName;
        } else {
            $error = 'Gagal mengupload foto.';
        }
    }

    if ($error === '') {
        $stmtUp = mysqli_prepare($conn, 'UPDATE users SET full_name = ?, photo = ? WHERE id = ?');
        mysqli_stmt_bind_param($stmtUp, 'ssi', $fullName, $photoPath, $userId);
        mysqli_stmt_execute($stmtUp);

        // update data lokal
        $user['full_name'] = $fullName;
        $user['photo'] = $photoPath;
        // opsional: perbarui nama tampilan di session jika mau
        if ($fullName !== '') {
            $_SESSION['username'] = $fullName;
        }

        $success = 'Profil berhasil diperbarui.';
    }
}

require_once __DIR__ . '/../../layout/header.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-6 col-lg-5">
        <h2 class="h4 mb-3">Profil Saya</h2>
        <p class="text-muted small mb-3">Ubah nama tampilan dan foto profil Anda.</p>

        <?php if ($success): ?>
            <div class="alert alert-success py-2"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger py-2"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="mb-3 text-center">
            <?php if (!empty($user['photo'])): ?>
                <img src="/<?php echo htmlspecialchars($user['photo']); ?>" alt="Foto Profil" class="rounded-circle mb-2" style="width:80px;height:80px;object-fit:cover;">
            <?php else: ?>
                <div class="rounded-circle bg-secondary mb-2 d-inline-flex align-items-center justify-content-center" style="width:80px;height:80px;color:#fff;">
                    <span style="font-size:1.5rem;">
                        <?php echo strtoupper(substr($user['full_name'] ?: $user['username'], 0, 1)); ?>
                    </span>
                </div>
            <?php endif; ?>
            <div class="small text-muted"><?php echo htmlspecialchars($user['role']); ?></div>
        </div>

        <form method="post" enctype="multipart/form-data" autocomplete="off">
            <div class="mb-3">
                <label class="form-label">Nama Tampilan</label>
                <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Foto Profil</label>
                <input type="file" name="photo" class="form-control" accept="image/*">
                <div class="form-text">Kosongkan jika tidak ingin mengubah foto.</div>
            </div>
            <div class="d-flex justify-content-between">
                <a href="../../dasboard.php" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../layout/footer.php'; ?>

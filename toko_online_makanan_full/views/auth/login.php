<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../app/models/User.php';

if (isset($_SESSION['login'])) {
	 header("Location: ../../dasboard.php");
	 exit;
}

$error = '';

if (isset($_POST['login'])) {
	 $username = trim($_POST['username']);
	 $password = trim($_POST['password']);

	 $userModel = new User();
	 $user = $userModel->authenticate($username, $password);

	 if ($user) {
	 	 $_SESSION['login'] = true;
	 	 $_SESSION['user_id'] = $user['id'];
	 	 $_SESSION['username'] = $user['username'];
	 	 $_SESSION['role'] = $user['role']; // admin atau user
	 	 header("Location: ../../dasboard.php");
	 	 exit;
	 } else {
	 	 $error = "Username atau password salah";
	 }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
	 <meta charset="UTF-8">
	 <meta name="viewport" content="width=device-width, initial-scale=1">
	 <title>Login</title>
	 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height:100vh;">

<div class="container">
	 <div class="row justify-content-center">
	 	 <div class="col-12 col-sm-8 col-md-6 col-lg-4">
	 	 	 <div class="card shadow-sm">
	 	 	 	 <div class="card-body">
	 	 	 	 	 <h4 class="mb-3 text-center">Login</h4>
	 	 	 	 	 <?php if ($error): ?>
	 	 	 	 	 	 <div class="alert alert-danger py-2"><?php echo $error; ?></div>
	 	 	 	 	 <?php endif; ?>
	 	 	 	 	 <form method="post" autocomplete="off">
	 	 	 	 	 	 <div class="mb-3">
	 	 	 	 	 	 	 <label class="form-label">Username</label>
	 	 	 	 	 	 	 <input type="text" name="username" class="form-control" required>
	 	 	 	 	 	 </div>
	 	 	 	 	 	 <div class="mb-3">
	 	 	 	 	 	 	 <label class="form-label">Password</label>
	 	 	 	 	 	 	 <input type="password" name="password" class="form-control" required>
	 	 	 	 	 	 </div>
	 	 	 	 	 	 <div class="d-grid">
	 	 	 	 	 	 	 <button type="submit" name="login" class="btn btn-primary">Login</button>
	 	 	 	 	 	 </div>
	 	 	 	 	 </form>
	 	 	 	 </div>
	 	 	 </div>
	 	 </div>
	 </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

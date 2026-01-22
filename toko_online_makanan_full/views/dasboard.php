<?php
// Redirect helper: jika ada yang mengakses views/dasboard.php,
// arahkan ke file dashboard utama di root project.
header('Location: ../dasboard.php');
exit;

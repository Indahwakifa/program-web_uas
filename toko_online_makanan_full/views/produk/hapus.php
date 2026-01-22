<?php
require_once '../../config.php';
require_once '../../app/models/Produk.php';

// proteksi login
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

// hanya admin yang boleh hapus
if (isset($_SESSION['role']) && $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$produk = new Produk();

// ambil id dari URL
$id = $_GET['id'];

// hapus data
$produk->hapus($id);

// kembali ke index
header("Location: index.php");

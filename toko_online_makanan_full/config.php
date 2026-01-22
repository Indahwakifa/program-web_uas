<?php
session_start();

// konfigurasi database (phpMyAdmin / XAMPP)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "toko_online_makanan_full";

// koneksi ke MySQL
$conn = mysqli_connect($host, $user, $pass, $db);

// cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

<?php
require_once __DIR__ . '/../core/Database.php';
class Produk extends Database{
	 // ambil semua data produk dengan optional search dan pagination
	 public function all($limit = null, $offset = null, $keyword = ''){
	 	 $sql = "SELECT * FROM produk";
	 	 $params = [];
	 	 if ($keyword !== '') {
	 	 	 $sql .= " WHERE nama_produk LIKE ?";
	 	 	 $params[] = "%".$keyword."%";
	 	 }
	 	 if ($limit !== null && $offset !== null) {
	 	 	 $sql .= " LIMIT ? OFFSET ?";
	 	 }
	 	 $stmt = mysqli_prepare($this->conn, $sql);
	 	 if ($stmt) {
	 	 	 if ($keyword !== '' && $limit !== null && $offset !== null) {
	 	 	 	 mysqli_stmt_bind_param($stmt, 'sii', $params[0], $limit, $offset);
	 	 	 } elseif ($keyword !== '') {
	 	 	 	 mysqli_stmt_bind_param($stmt, 's', $params[0]);
	 	 	 } elseif ($limit !== null && $offset !== null) {
	 	 	 	 mysqli_stmt_bind_param($stmt, 'ii', $limit, $offset);
	 	 	 }
	 	 	 mysqli_stmt_execute($stmt);
	 	 	 return mysqli_stmt_get_result($stmt);
	 	 }
	 	 return false;
	 }

	 public function countAll($keyword = ''){
	 	 $sql = "SELECT COUNT(*) AS total FROM produk";
	 	 $params = [];
	 	 if ($keyword !== '') {
	 	 	 $sql .= " WHERE nama_produk LIKE ?";
	 	 	 $params[] = "%".$keyword."%";
	 	 }
	 	 $stmt = mysqli_prepare($this->conn, $sql);
	 	 if ($stmt) {
	 	 	 if ($keyword !== '') {
	 	 	 	 mysqli_stmt_bind_param($stmt, 's', $params[0]);
	 	 	 }
	 	 	 mysqli_stmt_execute($stmt);
	 	 	 $result = mysqli_stmt_get_result($stmt);
	 	 	 $row = mysqli_fetch_assoc($result);
	 	 	 return (int)$row['total'];
	 	 }
	 	 return 0;
	 }

	 public function find($id){
	 	 $stmt = mysqli_prepare($this->conn, "SELECT * FROM produk WHERE id = ?");
	 	 mysqli_stmt_bind_param($stmt, 'i', $id);
	 	 mysqli_stmt_execute($stmt);
	 	 $result = mysqli_stmt_get_result($stmt);
	 	 return mysqli_fetch_assoc($result);
	 }

	 public function tambah($nama, $harga, $stok){
	 	 $stmt = mysqli_prepare($this->conn, "INSERT INTO produk (nama_produk, harga, stok) VALUES (?,?,?)");
	 	 mysqli_stmt_bind_param($stmt, 'sii', $nama, $harga, $stok);
	 	 return mysqli_stmt_execute($stmt);
	 }

	 public function ubah($id, $nama, $harga, $stok){
	 	 $stmt = mysqli_prepare($this->conn, "UPDATE produk SET nama_produk = ?, harga = ?, stok = ? WHERE id = ?");
	 	 mysqli_stmt_bind_param($stmt, 'siii', $nama, $harga, $stok, $id);
	 	 return mysqli_stmt_execute($stmt);
	 }

	 public function hapus($id){
	 	 $stmt = mysqli_prepare($this->conn, "DELETE FROM produk WHERE id = ?");
	 	 mysqli_stmt_bind_param($stmt, 'i', $id);
	 	 return mysqli_stmt_execute($stmt);
	 }
}
?>
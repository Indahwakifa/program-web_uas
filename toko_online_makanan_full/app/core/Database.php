<?php
require_once '../../config.php';
class Database{
 protected $conn;
 public function __construct(){
	 // gunakan koneksi global dari config.php
	 global $conn;
	 $this->conn = $conn;
 }
}
?>
<?php
class Produk {
    private $conn;

    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }

    public function all() {
        $data = [];
        $q = mysqli_query($this->conn, "SELECT * FROM produk");
        while ($row = mysqli_fetch_assoc($q)) {
            $data[] = $row;
        }
        return $data;
    }
}

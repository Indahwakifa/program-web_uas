<?php
require_once __DIR__ . '/../core/Database.php';

class User extends Database {
    public function findByUsername($username) {
        $stmt = mysqli_prepare($this->conn, "SELECT * FROM users WHERE username = ? LIMIT 1");
        if (!$stmt) return null;
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result) ?: null;
    }

    public function authenticate($username, $password) {
        $user = $this->findByUsername($username);
        if (!$user) return null;

        // Jika password sudah di-hash gunakan password_verify,
        // jika masih plain text, gunakan perbandingan biasa.
        if (strlen($user['password']) === 60 && password_get_info($user['password'])['algo'] !== 0) {
            if (!password_verify($password, $user['password'])) {
                return null;
            }
        } else {
            if ($user['password'] !== $password) {
                return null;
            }
        }
        return $user;
    }
}

<?php

class Authorization {

    public function requireLogin() {

        if (!isset($_SESSION['id'])) {
            header("Location: login.php");
            exit;
        }
    }

   public function requireRole($roles) {

    $this->requireLogin();

    $roleSekarang = strtolower(trim($_SESSION['role']));

    $roles = array_map('strtolower', $roles);

    if (!in_array($roleSekarang, $roles, true)) {
        http_response_code(403);
        die("Akses ditolak! Kamu tidak memiliki hak akses.");
    }
}

    public function isAdmin() {
        return isset($_SESSION['role']) &&
               $_SESSION['role'] === 'admin';
    }

    public function isAnggota() {
        return isset($_SESSION['role']) &&
               $_SESSION['role'] === 'anggota';
    }
}
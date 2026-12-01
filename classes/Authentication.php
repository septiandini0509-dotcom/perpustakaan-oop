<?php

require_once __DIR__ . '/../config/Database.php';

class Authentication extends Database {

    public function __construct() {
        parent::__construct();
    }

    public function login($email, $password) {

        $sql = "SELECT * FROM users WHERE email = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $hasil = $stmt->get_result();
        $user = $hasil->fetch_assoc();

        if ($user && $password === $user['password']) {
            return $user;
        }

        return false;
    }
}
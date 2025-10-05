<?php
require_once "User.php";
require_once "Login.php";

class Mahasiswa extends User implements Login {
    public function __construct($nama) {
        parent::__construct($nama);
    }

    public function getRole() {
        return "Mahasiswa";
    }

    public function login($username, $password) {
        if ($password === "1234") {
            echo "Login berhasil untuk Mahasiswa: $username" . PHP_EOL;
        } else {
            echo "Login gagal untuk Mahasiswa: $username" . PHP_EOL;
        }
    }
}

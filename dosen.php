<?php
require_once "User.php";
require_once "Notifikasi.php";
require_once "Login.php";

class Dosen extends User implements Notifikasi, Login {
    public function __construct($nama) {
        parent::__construct($nama);
    }

    public function getRole() {
        return "Dosen";
    }

    public function kirimNotifikasi($pesan) {
        echo "Notifikasi: " . $pesan . PHP_EOL;
    }

    public function login($username, $password) {
        if ($password === "1234") {
            echo "Login berhasil untuk Dosen: $username" . PHP_EOL;
        } else {
            echo "Login gagal untuk Dosen: $username" . PHP_EOL;
        }
    }
}

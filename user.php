<?php

class User {
    protected $nama;

    public function __construct($nama) {
        $this->nama = $nama;
    }

    public function getUsername() {
        return $this->nama;
    }

    public function getRole() {
        return "User";
    }
}

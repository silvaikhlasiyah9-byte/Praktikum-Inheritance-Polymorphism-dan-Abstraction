<?php
require_once "Mahasiswa.php";
require_once "Dosen.php";


// Membuat objek dari Mahasiswa dan Dosen
$mahasiswa1 = new Mahasiswa("Rina");
$dosen1 = new Dosen("Pak Ahmad");

// Menampilkan peran masing-masing
echo "Role Mahasiswa: " . $mahasiswa1->getRole() . PHP_EOL;
echo "\nRole Dosen: " . $dosen1->getRole() . PHP_EOL;
echo PHP_EOL;

// Fungsi polymorphism
function tampilkanInfoUser(User $user) {
    echo "\nNama : " . $user->getUsername() . PHP_EOL;
    echo "\nRole : " . $user->getRole() . PHP_EOL;
    echo "\n-----------------------------" . PHP_EOL;
}

// Memanggil fungsi tampilkanInfoUser untuk keduanya
tampilkanInfoUser($mahasiswa1);
tampilkanInfoUser($dosen1);

// Memanggil notifikasi untuk dosen
$dosen1->kirimNotifikasi("\nAbsen kelas telah dibuka!");

echo PHP_EOL . "\n=== Uji Login ===" . PHP_EOL;
$mahasiswa1->login("Rina", "1234");
$dosen1->login("Pak Ahmad", "4321");
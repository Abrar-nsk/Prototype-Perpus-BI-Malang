<?php

$hostname      = 'localhost';
$username      = 'root';
$password      = '';
$database_name = 'db_glam_perpus_bi_malang';

// 1. Membuka koneksi ke basis data MySQL menggunakan MySQLi
$db = mysqli_connect($hostname, $username, $password, $database_name);

// 2. Memeriksa keberhasilan koneksi
if (!$db) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// 3. Mengatur set karakter ke utf8mb4 agar mendukung semua karakter teks secara optimal
mysqli_set_charset($db, 'utf8mb4');

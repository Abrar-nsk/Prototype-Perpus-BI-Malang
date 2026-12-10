<?php
/**
 * proses_login.php
 * Logika validasi login anggota Perpustakaan BI Malang
 */

require_once 'lib/fungsi.php';

// Memastikan proses login dikirim melalui form POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    arahkan('login.php');
}

// SEQUENCE: membaca input pengguna
$email    = input_teks('email');
$password = isset($_POST['password']) && is_string($_POST['password']) ? trim($_POST['password']) : '';

// SELECTION: memeriksa kelengkapan input
if ($email === '' || $password === '') {
    set_flash('error', 'Email dan password wajib diisi.');
    arahkan('login.php');
}

// SELECTION: memeriksa format email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_flash('error', 'Format alamat email tidak valid.');
    arahkan('login.php');
}

// Memeriksa kecocokan email dengan data pengguna
$akun = cari_pengguna_by_email($email);

// SELECTION: menentukan hasil login dengan memverifikasi password
if ($akun !== null && !empty($akun['password']) && password_verify($password, $akun['password'])) {
    // Login berhasil
    session_regenerate_id(true);

    $_SESSION['pengguna'] = [
        'id_pengguna' => $akun['id_pengguna'],
        'nama'        => $akun['nama'],
        'email'       => $akun['email'],
        'kategori'    => $akun['kategori'],
        'role'        => $akun['role'] ?? 'anggota',
    ];

    if (($akun['role'] ?? '') === 'admin') {
        set_flash('sukses', 'Login berhasil sebagai Administrator. Selamat datang, ' . $akun['nama'] . '!');
    } else {
        set_flash('sukses', 'Login berhasil sebagai Anggota. Selamat datang, ' . $akun['nama'] . '!');
    }
    arahkan('index.php');
} else {
    // Login gagal
    set_flash('error', 'Email atau password yang Anda masukkan salah.');
    arahkan('login.php');
}

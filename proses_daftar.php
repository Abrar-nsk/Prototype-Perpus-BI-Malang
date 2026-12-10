<?php
/**
 * proses_daftar.php — Validasi & penyimpanan pendaftaran anggota baru
 * Alur: daftar.php -> proses_daftar.php -> login.php (jika berhasil)
 */

require_once 'lib/fungsi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    arahkan('daftar.php');
}

if (sudah_login()) {
    arahkan('index.php');
}

/* SEQUENCE: baca input */
$nama     = strtoupper(input_teks('nama'));
$email    = input_teks('email');
$password = isset($_POST['password']) && is_string($_POST['password']) ? trim($_POST['password']) : '';
$konfirmasi_password = isset($_POST['konfirmasi_password']) && is_string($_POST['konfirmasi_password']) ? trim($_POST['konfirmasi_password']) : '';
$kategori = input_teks('kategori');
$jk       = input_teks('jk');

$minat_kirim = (isset($_POST['minat']) && is_array($_POST['minat'])) ? $_POST['minat'] : [];
$minat       = array_values(array_intersect($minat_kirim, ['literatur', 'mata_uang']));

/* SELECTION: validasi tiap field */
$errors = [];

if ($nama === '' || !preg_match('/^[A-Z]+( [A-Z]+)*$/', $nama) || strlen($nama) > 100) {
    $errors[] = 'Nama lengkap hanya boleh berisi huruf kapital A-Z dan spasi.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Format alamat email tidak valid.';
} elseif (email_terdaftar($email)) {
    $errors[] = 'Email tersebut sudah terdaftar. Silakan login.';
}

if (strlen($password) < 6) {
    $errors[] = 'Password minimal harus 6 karakter.';
} elseif ($password !== $konfirmasi_password) {
    $errors[] = 'Konfirmasi password tidak cocok dengan password.';
}

if (!in_array($kategori, ['mahasiswa', 'peneliti', 'umum'], true)) {
    $errors[] = 'Kategori anggota belum dipilih.';
}

if (!in_array($jk, ['L', 'P'], true)) {
    $errors[] = 'Jenis kelamin belum dipilih.';
}

/* Jika ada kesalahan: simpan isian lama dan kembali ke formulir */
if (!empty($errors)) {
    $_SESSION['old'] = [
        'nama'     => $nama,
        'email'    => $email,
        'kategori' => $kategori,
        'jk'       => $jk,
        'minat'    => $minat,
    ];
    set_flash('error', $errors);
    arahkan('daftar.php');
}

/* Simpan anggota baru ke database */
$akun_baru = [
    'nama'       => $nama,
    'email'      => $email,
    'password'   => $password,
    'kategori'   => $kategori,
    'jk'         => $jk,
    'minat'      => $minat,
    'tgl_daftar' => date('Y-m-d H:i:s'),
    'role'       => 'anggota',
];

if (!simpan_pengguna($akun_baru)) {
    set_flash('error', 'Data gagal disimpan ke database.');
    arahkan('daftar.php');
}

set_flash('sukses', 'Pendaftaran berhasil! Silakan login dengan email dan password Anda.');
arahkan('login.php');

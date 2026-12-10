<?php
/**
 * proses_favorit.php — Tambah / hapus favorit (khusus anggota yang sudah login)
 * Alur: detail-koleksi.php / favorit.php -> proses_favorit.php -> kembali ke halaman asal
 */

require_once 'lib/fungsi.php';

// SELECTION: tamu tidak boleh mengakses proses ini sama sekali
wajib_login('Silakan login terlebih dahulu untuk menggunakan fitur favorit.');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    arahkan('favorit.php');
}

// SEQUENCE: baca input
$id      = input_teks('id');
$aksi    = input_teks('aksi');
$kembali = input_teks('kembali');

// SELECTION: validasi token, id koleksi, dan jenis aksi
if (!csrf_valid($_POST['csrf'] ?? null)) {
    set_flash('error', 'Permintaan tidak valid. Silakan coba lagi.');
    arahkan('index.php');
}

if (cari_koleksi($id) === null || !in_array($aksi, ['tambah', 'hapus'], true)) {
    set_flash('error', 'Koleksi atau aksi tidak dikenal.');
    arahkan('katalog-literatur.php');
}

// Tujuan kembali dibatasi ke daftar putih agar tidak bisa dipakai untuk open redirect
$koleksi = cari_koleksi($id);
$tujuan  = ($kembali === 'favorit') ? 'favorit.php' : url_detail($koleksi);

if (!ubah_favorit($id, $aksi)) {
    set_flash('error', 'Favorit gagal diperbarui di database. Silakan coba lagi.');
    arahkan($tujuan);
}

$judul = $koleksi['judul'];
set_flash(
    'sukses',
    ($aksi === 'tambah')
        ? '"' . $judul . '" ditambahkan ke favorit.'
        : '"' . $judul . '" dihapus dari favorit.'
);
arahkan($tujuan);

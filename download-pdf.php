<?php
require_once 'lib/fungsi.php';

// Pastikan pengguna sudah login
wajib_login('Silakan login terlebih dahulu untuk mengunduh PDF.');

$id = $_GET['id'] ?? '';

if (!ctype_digit((string) $id)) {
    http_response_code(400);
    exit('ID koleksi tidak valid.');
}

// Ambil data koleksi dari database
$koleksi = cari_koleksi($id);

if ($koleksi === null || empty($koleksi['file_pdf'])) {
    http_response_code(404);
    exit('File PDF tidak ditemukan.');
}

// Tentukan lokasi file
$folder_proyek = __DIR__;
$path_pdf = realpath($folder_proyek . '/' . $koleksi['file_pdf']);
$folder_pdf = realpath($folder_proyek . '/dokumen/pdf');
$folder_uploads_pdf = realpath($folder_proyek . '/uploads/pdf');

// Pastikan file berada di dalam folder yang diizinkan
$is_valid_dir = false;
if ($folder_pdf && strpos($path_pdf, $folder_pdf . DIRECTORY_SEPARATOR) === 0) {
    $is_valid_dir = true;
}
if ($folder_uploads_pdf && strpos($path_pdf, $folder_uploads_pdf . DIRECTORY_SEPARATOR) === 0) {
    $is_valid_dir = true;
}

if ($path_pdf === false || !is_file($path_pdf) || !$is_valid_dir) {
    http_response_code(404);
    exit('File PDF tidak tersedia.');
}

// Kirim file untuk diunduh
$nama_file = basename($path_pdf);

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $nama_file . '"');
header('Content-Length: ' . filesize($path_pdf));

readfile($path_pdf);
exit;

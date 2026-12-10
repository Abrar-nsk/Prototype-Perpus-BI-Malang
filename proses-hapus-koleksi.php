<?php
require_once 'lib/fungsi.php';

// Pastikan hanya admin yang dapat menghapus data
wajib_admin();

// Pastikan permintaan menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    arahkan('kelola-koleksi.php');
}

// Validasi token CSRF
if (!csrf_valid($_POST['csrf'] ?? '')) {
    set_flash('error', 'Permintaan tidak valid. Silakan coba kembali.');
    arahkan('kelola-koleksi.php');
}

// Ambil ID koleksi
$id = filter_input(INPUT_POST, 'id_koleksi', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    set_flash('error', 'ID koleksi tidak valid.');
    arahkan('kelola-koleksi.php');
}

// Hapus data koleksi menggunakan MySQLi
try {
    $sql = "DELETE FROM koleksi
            WHERE id_koleksi = ?";

    $stmt = mysqli_prepare($db, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $jumlah_dihapus = mysqli_stmt_affected_rows($stmt);

    mysqli_stmt_close($stmt);

    if ($jumlah_dihapus > 0) {
        set_flash('sukses', 'Data koleksi berhasil dihapus.');
    } else {
        set_flash('error', 'Data koleksi tidak ditemukan.');
    }

    arahkan('kelola-koleksi.php');

} catch (mysqli_sql_exception $e) {
    set_flash('error', 'Terjadi kesalahan saat menghapus data koleksi.');
    arahkan('kelola-koleksi.php');
}

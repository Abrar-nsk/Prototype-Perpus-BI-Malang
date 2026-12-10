<?php
/**
 * service/tes-koneksi.php
 * Pengujian koneksi PHP ke MySQL
 */

require_once __DIR__ . '/database.php';

echo "Koneksi PHP dengan MySQL berhasil! (Host: " . mysqli_get_host_info($db) . ")";

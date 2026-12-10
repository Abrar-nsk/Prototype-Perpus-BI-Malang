<?php
require_once 'lib/fungsi.php';

// Hapus seluruh data sesi, lalu mulai sesi baru hanya untuk pesan konfirmasi
$_SESSION = [];
session_regenerate_id(true);
set_flash('sukses', 'Anda telah keluar dari akun.');
arahkan('login.php');

<?php
/**
 * lib/fungsi.php
 * Fungsi bersama: sesi, pengelolaan data (MySQLi), pesan flash, dan helper.
 * Wajib di-require PALING ATAS pada setiap halaman (sebelum ada output HTML).
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../service/database.php';

// Pastikan id_pengguna terisi pada sesi jika akun sedang login
if (!empty($_SESSION['pengguna']) && empty($_SESSION['pengguna']['id_pengguna']) && !empty($_SESSION['pengguna']['email'])) {
    if (isset($db)) {
        $stmtSesi = mysqli_prepare($db, "SELECT id_pengguna FROM pengguna WHERE LOWER(email) = LOWER(?) LIMIT 1");
        if ($stmtSesi) {
            $emailSesi = $_SESSION['pengguna']['email'];
            mysqli_stmt_bind_param($stmtSesi, 's', $emailSesi);
            mysqli_stmt_execute($stmtSesi);
            $resSesi = mysqli_stmt_get_result($stmtSesi);
            if ($rowSesi = mysqli_fetch_assoc($resSesi)) {
                $_SESSION['pengguna']['id_pengguna'] = (int) $rowSesi['id_pengguna'];
            }
            mysqli_stmt_close($stmtSesi);
        }
    }
}

/* ==========================================================================
   Helper Umum
   ========================================================================== */

// Escape output agar aman dari XSS
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Redirect ke URL tujuan
function arahkan($url)
{
    header('Location: ' . $url);
    exit;
}

// Periksa status login pengguna
function sudah_login()
{
    return !empty($_SESSION['pengguna']);
}

// Penjaga halaman/proses khusus anggota: tamu dialihkan ke login
function wajib_login($pesan = 'Silakan login terlebih dahulu untuk menggunakan fitur ini.')
{
    if (!sudah_login()) {
        set_flash('error', $pesan);
        arahkan('login.php');
    }
}

// Penjaga halaman/proses khusus administrator
function wajib_admin()
{
    wajib_login('Silakan login terlebih dahulu.');

    if (($_SESSION['pengguna']['role'] ?? '') !== 'admin') {
        set_flash('error', 'Anda tidak memiliki akses sebagai admin.');
        arahkan('index.php');
    }
}

// Periksa apakah pengguna saat ini adalah admin
function is_admin()
{
    return sudah_login() && (($_SESSION['pengguna']['role'] ?? '') === 'admin');
}

// Token CSRF untuk form POST yang mengubah data
function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

// Validasi token CSRF
function csrf_valid($token)
{
    return is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

// Ambil input POST berupa teks
function input_teks($kunci)
{
    return (isset($_POST[$kunci]) && is_string($_POST[$kunci])) ? trim($_POST[$kunci]) : '';
}

/* ==========================================================================
   Pengelolaan Akun Pengguna (MySQLi)
   ========================================================================== */

// Mengambil daftar minat anggota dari tabel relasi
function ambil_minat_pengguna($idPengguna)
{
    global $db;

    $sql = "SELECT m.nama_minat
            FROM anggota_minat AS am
            INNER JOIN minat AS m
                ON am.id_minat = m.id_minat
            WHERE am.id_pengguna = ?
            ORDER BY m.id_minat";

    $stmt = mysqli_prepare($db, $sql);
    if (!$stmt) {
        return [];
    }

    $idInt = (int) $idPengguna;
    mysqli_stmt_bind_param($stmt, 'i', $idInt);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $minat = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $minat[] = $row['nama_minat'];
    }
    mysqli_stmt_close($stmt);

    return $minat;
}

// Mencari akun berdasarkan email (untuk proses login)
function cari_pengguna_by_email($email)
{
    global $db;

    $sql = "SELECT
                p.*,
                k.nama_kategori AS kategori
            FROM pengguna AS p
            INNER JOIN kategori_anggota AS k
                ON p.id_kategori = k.id_kategori
            WHERE LOWER(p.email) = LOWER(?)
            LIMIT 1";

    $stmt = mysqli_prepare($db, $sql);
    if (!$stmt) {
        return null;
    }

    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $akun = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($akun) {
        $akun['minat'] = ambil_minat_pengguna($akun['id_pengguna']);
    }

    return $akun ?: null;
}

// Memeriksa apakah email sudah terdaftar
function email_terdaftar($email)
{
    global $db;

    $sql = "SELECT id_pengguna FROM pengguna
            WHERE LOWER(email) = LOWER(?)
            LIMIT 1";

    $stmt = mysqli_prepare($db, $sql);
    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $terdaftar = (mysqli_fetch_assoc($result) !== null);
    mysqli_stmt_close($stmt);

    return $terdaftar;
}

// Menyimpan satu anggota baru ke MySQL menggunakan transaksi
function simpan_pengguna(array $akun)
{
    global $db;

    try {
        mysqli_begin_transaction($db);

        // Cari ID kategori anggota
        $sqlKategori = "SELECT id_kategori
                        FROM kategori_anggota
                        WHERE nama_kategori = ?
                        LIMIT 1";

        $stmtKategori = mysqli_prepare($db, $sqlKategori);
        if (!$stmtKategori) {
            throw new Exception('Gagal mempersiapkan kueri kategori.');
        }

        mysqli_stmt_bind_param($stmtKategori, 's', $akun['kategori']);
        mysqli_stmt_execute($stmtKategori);
        $resKategori = mysqli_stmt_get_result($stmtKategori);
        $rowKategori = mysqli_fetch_assoc($resKategori);
        mysqli_stmt_close($stmtKategori);

        if (!$rowKategori) {
            throw new Exception('Kategori anggota tidak ditemukan.');
        }

        $idKategori = (int) $rowKategori['id_kategori'];

        // Ambil pilihan minat anggota
        $minat = is_array($akun['minat'] ?? null)
            ? $akun['minat']
            : [];

        // Hash password
        $passwordHash = isset($akun['password']) && $akun['password'] !== ''
            ? (password_get_info($akun['password'])['algo']
                ? $akun['password']
                : password_hash($akun['password'], PASSWORD_DEFAULT))
            : password_hash('password123', PASSWORD_DEFAULT);

        // Simpan data anggota menggunakan relasi kategori
        $sqlPengguna = "INSERT INTO pengguna
            (nama, email, password, id_kategori, jk, tgl_daftar, role)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmtPengguna = mysqli_prepare($db, $sqlPengguna);
        if (!$stmtPengguna) {
            throw new Exception('Gagal mempersiapkan kueri pengguna.');
        }

        $role = $akun['role'] ?? 'anggota';
        mysqli_stmt_bind_param(
            $stmtPengguna,
            'sssisss',
            $akun['nama'],
            $akun['email'],
            $passwordHash,
            $idKategori,
            $akun['jk'],
            $akun['tgl_daftar'],
            $role
        );
        mysqli_stmt_execute($stmtPengguna);

        $idPengguna = mysqli_insert_id($db);
        mysqli_stmt_close($stmtPengguna);

        if (!$idPengguna) {
            throw new Exception('Gagal mendapatkan ID pengguna baru.');
        }

        // Simpan minat ke tabel penghubung
        $sqlMinat = "INSERT INTO anggota_minat (id_pengguna, id_minat)
                     SELECT ?, id_minat
                     FROM minat
                     WHERE nama_minat = ?";

        $stmtMinat = mysqli_prepare($db, $sqlMinat);
        if (!$stmtMinat) {
            throw new Exception('Gagal mempersiapkan kueri minat.');
        }

        foreach ($minat as $namaMinat) {
            mysqli_stmt_bind_param($stmtMinat, 'is', $idPengguna, $namaMinat);
            mysqli_stmt_execute($stmtMinat);

            if (mysqli_stmt_affected_rows($stmtMinat) <= 0) {
                mysqli_stmt_close($stmtMinat);
                throw new Exception('Minat anggota tidak ditemukan.');
            }
        }
        mysqli_stmt_close($stmtMinat);

        mysqli_commit($db);
        return true;

    } catch (Throwable $e) {
        mysqli_rollback($db);
        return false;
    }
}

/* ==========================================================================
   Pesan Flash (Notifikasi Sesi)
   ========================================================================== */

function set_flash($tipe, $pesan)
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => (array) $pesan];
}

function tampil_flash()
{
    if (empty($_SESSION['flash'])) {
        return;
    }

    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);

    $kelas = ($f['tipe'] === 'sukses') ? 'alert-sukses' : 'alert-error';
    echo '<div class="alert ' . $kelas . '" role="alert">';
    if (count($f['pesan']) === 1) {
        echo e($f['pesan'][0]);
    } else {
        echo '<ul>';
        foreach ($f['pesan'] as $p) {
            echo '<li>' . e($p) . '</li>';
        }
        echo '</ul>';
    }
    echo '</div>';
}

/* ==========================================================================
   Koleksi & Katalog (MySQLi)
   ========================================================================== */

// Data koleksi untuk beranda & kartu katalog
function daftar_koleksi()
{
    global $db;

    $sql = "SELECT
                k.id_koleksi,
                k.judul_koleksi AS judul,
                k.gambar,
                k.judul_koleksi AS alt,
                kk.nama_kategori AS kategori,
                CASE
                    WHEN kk.nama_kategori = 'Literatur' THEN 'literatur'
                    WHEN kk.nama_kategori = 'Mata Uang Bersejarah' THEN 'mata_uang'
                END AS jenis
            FROM koleksi AS k
            INNER JOIN kategori_koleksi AS kk
                ON k.id_kategori = kk.id_kategori
            ORDER BY k.id_koleksi DESC";

    $result = mysqli_query($db, $sql);
    if (!$result) {
        return [];
    }

    $daftar = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_free_result($result);

    return $daftar;
}

// Pencarian semua koleksi (Literatur & Mata Uang Bersejarah)
function cari_semua_koleksi($keyword = '', $bidang = 'semua', $kategori = 'semua')
{
    global $db;

    $keyword = trim((string) $keyword);
    $params  = [];
    $types   = '';
    $where   = [];

    if ($kategori !== '' && $kategori !== 'semua') {
        $where[] = "kk.nama_kategori = ?";
        $types   .= 's';
        $params[] = $kategori;
    }

    if ($keyword !== '') {
        $like = '%' . $keyword . '%';

        switch ($bidang) {
            case 'judul':
                $where[] = "k.judul_koleksi LIKE ?";
                $types   .= 's';
                $params[] = $like;
                break;

            case 'pengarang':
                $where[] = "k.pengarang LIKE ?";
                $types   .= 's';
                $params[] = $like;
                break;

            case 'subjek':
                $where[] = "k.subjek_kata_kunci LIKE ?";
                $types   .= 's';
                $params[] = $like;
                break;

            case 'penerbit':
                $where[] = "k.penerbit LIKE ?";
                $types   .= 's';
                $params[] = $like;
                break;

            case 'nominal':
                $where[] = "k.nominal LIKE ?";
                $types   .= 's';
                $params[] = $like;
                break;

            default:
                $where[] = "(k.judul_koleksi LIKE ?
                            OR k.pengarang LIKE ?
                            OR k.penerbit LIKE ?
                            OR k.subjek_kata_kunci LIKE ?
                            OR k.nominal LIKE ?
                            OR k.jenis_bahan LIKE ?
                            OR k.nomor_inventaris LIKE ?
                            OR k.abstrak LIKE ?)";
                $types   .= 'ssssssss';
                for ($i = 0; $i < 8; $i++) {
                    $params[] = $like;
                }
                break;
        }
    }

    $sql = "SELECT
                k.*,
                kk.nama_kategori AS kategori,
                k.judul_koleksi AS judul,
                k.jenis_bahan AS jenis,
                k.tahun_terbit AS tahun,
                k.subjek_kata_kunci AS subjek
            FROM koleksi AS k
            INNER JOIN kategori_koleksi AS kk
                ON k.id_kategori = kk.id_kategori";

    if (!empty($where)) {
        $sql .= " WHERE " . implode(' AND ', $where);
    }

    $sql .= " ORDER BY k.id_koleksi DESC";

    if (empty($params)) {
        $result = mysqli_query($db, $sql);
        if (!$result) {
            return [];
        }
        $hasil = mysqli_fetch_all($result, MYSQLI_ASSOC);
        mysqli_free_result($result);
        return $hasil;
    }

    $stmt = mysqli_prepare($db, $sql);
    if (!$stmt) {
        return [];
    }

    mysqli_stmt_bind_param($stmt, $types, ...$params);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $hasil = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    return $hasil;
}

// Semua koleksi berkategori 'Literatur'
function daftar_literatur()
{
    global $db;

    $sql = "SELECT
                k.id_koleksi,
                k.judul_koleksi AS judul,
                k.gambar,
                k.jenis_bahan AS jenis,
                k.pengarang,
                k.penerbit,
                k.tahun_terbit AS tahun,
                k.bahasa,
                k.subjek_kata_kunci AS subjek,
                k.abstrak,
                kk.nama_kategori AS kategori
            FROM koleksi AS k
            INNER JOIN kategori_koleksi AS kk
                ON k.id_kategori = kk.id_kategori
            WHERE kk.nama_kategori = 'Literatur'
            ORDER BY k.id_koleksi DESC";

    $result = mysqli_query($db, $sql);
    if (!$result) {
        return [];
    }

    $hasil = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $hasil[$row['id_koleksi']] = $row;
    }
    mysqli_free_result($result);

    return $hasil;
}

// Satu koleksi literatur berdasarkan ID
function cari_literatur($id)
{
    global $db;

    if (!is_string($id) && !is_int($id)) {
        return null;
    }

    $sql = "SELECT
                k.id_koleksi,
                k.judul_koleksi AS judul,
                k.gambar,
                k.file_pdf,
                k.jenis_bahan AS jenis,
                k.pengarang,
                k.penerbit,
                k.tahun_terbit AS tahun,
                k.bahasa,
                k.subjek_kata_kunci AS subjek,
                k.abstrak,
                kk.nama_kategori AS kategori
            FROM koleksi AS k
            INNER JOIN kategori_koleksi AS kk
                ON k.id_kategori = kk.id_kategori
            WHERE k.id_koleksi = ?
                AND kk.nama_kategori = 'Literatur'
            LIMIT 1";

    $stmt = mysqli_prepare($db, $sql);
    if (!$stmt) {
        return null;
    }

    $idInt = (int) $id;
    mysqli_stmt_bind_param($stmt, 'i', $idInt);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $buku = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    return $buku ?: null;
}

// Tampilkan nilai metadata; NULL/kosong ditampilkan sebagai "-"
function tampil_nilai($nilai)
{
    return (is_null($nilai) || trim((string) $nilai) === '') ? '-' : e($nilai);
}

// Semua koleksi berkategori 'Mata Uang Bersejarah'
function daftar_mata_uang()
{
    global $db;

    $sql = "SELECT
                k.*,
                kk.nama_kategori AS kategori,
                k.judul_koleksi AS judul,
                k.jenis_bahan AS jenis,
                k.tahun_terbit AS tahun,
                k.subjek_kata_kunci AS subjek
            FROM koleksi AS k
            INNER JOIN kategori_koleksi AS kk
                ON k.id_kategori = kk.id_kategori
            WHERE kk.nama_kategori = 'Mata Uang Bersejarah'
            ORDER BY k.id_koleksi DESC";

    $result = mysqli_query($db, $sql);
    if (!$result) {
        return [];
    }

    $hasil = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $hasil[$row['id_koleksi']] = $row;
    }
    mysqli_free_result($result);

    return $hasil;
}

// Satu koleksi mata uang berdasarkan id_koleksi
function cari_mata_uang($id)
{
    global $db;

    if (!is_string($id) && !is_int($id)) {
        return null;
    }

    $sql = "SELECT
                k.*,
                kk.nama_kategori AS kategori,
                k.judul_koleksi AS judul,
                k.jenis_bahan AS jenis,
                k.tahun_terbit AS tahun,
                k.subjek_kata_kunci AS subjek
            FROM koleksi AS k
            INNER JOIN kategori_koleksi AS kk
                ON k.id_kategori = kk.id_kategori
            WHERE k.id_koleksi = ?
                AND kk.nama_kategori = 'Mata Uang Bersejarah'
            LIMIT 1";

    $stmt = mysqli_prepare($db, $sql);
    if (!$stmt) {
        return null;
    }

    $idInt = (int) $id;
    mysqli_stmt_bind_param($stmt, 'i', $idInt);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $uang = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    return $uang ?: null;
}

// Satu koleksi dari kategori apa pun (dipakai fitur favorit)
function cari_koleksi($id)
{
    global $db;

    if (!is_string($id) && !is_int($id)) {
        return null;
    }

    $sql = "SELECT
                k.*,
                kk.nama_kategori AS kategori,
                k.judul_koleksi AS judul,
                k.jenis_bahan AS jenis,
                k.tahun_terbit AS tahun,
                k.subjek_kata_kunci AS subjek
            FROM koleksi AS k
            INNER JOIN kategori_koleksi AS kk
                ON k.id_kategori = kk.id_kategori
            WHERE k.id_koleksi = ?
            LIMIT 1";

    $stmt = mysqli_prepare($db, $sql);
    if (!$stmt) {
        return null;
    }

    $idInt = (int) $id;
    mysqli_stmt_bind_param($stmt, 'i', $idInt);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $koleksi = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    return $koleksi ?: null;
}

// Alamat halaman detail sesuai kategori koleksi
function url_detail($koleksi)
{
    $halaman = (($koleksi['kategori'] ?? '') === 'Mata Uang Bersejarah')
        ? 'detail-mata-uang.php'
        : 'detail-koleksi.php';
    return $halaman . '?id=' . urlencode((string) ($koleksi['id_koleksi'] ?? ''));
}

/* ==========================================================================
   Favorit Anggota (MySQLi)
   ========================================================================== */

// Daftar id_koleksi yang difavoritkan anggota yang sedang login
function daftar_favorit()
{
    global $db;

    if (!sudah_login()) {
        return [];
    }

    $id_pengguna = $_SESSION['pengguna']['id_pengguna'] ?? null;
    if (!$id_pengguna && !empty($_SESSION['pengguna']['email'])) {
        $stmtEmail = mysqli_prepare($db, "SELECT id_pengguna FROM pengguna WHERE LOWER(email) = LOWER(?) LIMIT 1");
        if ($stmtEmail) {
            $email = $_SESSION['pengguna']['email'];
            mysqli_stmt_bind_param($stmtEmail, 's', $email);
            mysqli_stmt_execute($stmtEmail);
            $res = mysqli_stmt_get_result($stmtEmail);
            if ($row = mysqli_fetch_assoc($res)) {
                $id_pengguna = (int) $row['id_pengguna'];
                $_SESSION['pengguna']['id_pengguna'] = $id_pengguna;
            }
            mysqli_stmt_close($stmtEmail);
        }
    }

    if (!$id_pengguna) {
        return [];
    }

    $sql = "SELECT id_koleksi FROM favorit
            WHERE id_pengguna = ?
            ORDER BY id_favorit DESC";

    $stmt = mysqli_prepare($db, $sql);
    if (!$stmt) {
        return [];
    }

    $idInt = (int) $id_pengguna;
    mysqli_stmt_bind_param($stmt, 'i', $idInt);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $favorit = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $favorit[] = (string) $row['id_koleksi'];
    }
    mysqli_stmt_close($stmt);

    return $favorit;
}

// Periksa apakah satu koleksi masuk favorit
function is_favorit($id)
{
    return in_array((string) $id, daftar_favorit(), true);
}

// Tambah atau hapus favorit anggota
function ubah_favorit($id, $aksi)
{
    global $db;

    if (!sudah_login()) {
        return false;
    }

    if (!ctype_digit((string) $id) || cari_koleksi($id) === null) {
        return false;
    }

    if (!in_array($aksi, ['tambah', 'hapus'], true)) {
        return false;
    }

    $id_pengguna = $_SESSION['pengguna']['id_pengguna'] ?? null;
    if (!$id_pengguna && !empty($_SESSION['pengguna']['email'])) {
        $stmtEmail = mysqli_prepare($db, "SELECT id_pengguna FROM pengguna WHERE LOWER(email) = LOWER(?) LIMIT 1");
        if ($stmtEmail) {
            $email = $_SESSION['pengguna']['email'];
            mysqli_stmt_bind_param($stmtEmail, 's', $email);
            mysqli_stmt_execute($stmtEmail);
            $res = mysqli_stmt_get_result($stmtEmail);
            if ($row = mysqli_fetch_assoc($res)) {
                $id_pengguna = (int) $row['id_pengguna'];
                $_SESSION['pengguna']['id_pengguna'] = $id_pengguna;
            }
            mysqli_stmt_close($stmtEmail);
        }
    }

    if (!$id_pengguna) {
        return false;
    }

    $id_pengguna = (int) $id_pengguna;
    $id_koleksi  = (int) $id;

    try {
        if ($aksi === 'tambah') {
            // Periksa apakah koleksi sudah menjadi favorit
            $sqlCheck = "SELECT id_favorit FROM favorit WHERE id_pengguna = ? AND id_koleksi = ? LIMIT 1";
            $stmt = mysqli_prepare($db, $sqlCheck);
            if (!$stmt) {
                return false;
            }

            mysqli_stmt_bind_param($stmt, 'ii', $id_pengguna, $id_koleksi);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            $sudahAda = (mysqli_fetch_assoc($res) !== null);
            mysqli_stmt_close($stmt);

            if ($sudahAda) {
                return true;
            }

            // Simpan favorit baru
            $sqlInsert = "INSERT INTO favorit (id_pengguna, id_koleksi) VALUES (?, ?)";
            $stmtInsert = mysqli_prepare($db, $sqlInsert);
            if (!$stmtInsert) {
                return false;
            }

            mysqli_stmt_bind_param($stmtInsert, 'ii', $id_pengguna, $id_koleksi);
            $sukses = mysqli_stmt_execute($stmtInsert);
            mysqli_stmt_close($stmtInsert);

            return (bool) $sukses;
        } else {
            // Hapus dari favorit
            $sqlDelete = "DELETE FROM favorit WHERE id_pengguna = ? AND id_koleksi = ?";
            $stmtDelete = mysqli_prepare($db, $sqlDelete);
            if (!$stmtDelete) {
                return false;
            }

            mysqli_stmt_bind_param($stmtDelete, 'ii', $id_pengguna, $id_koleksi);
            $sukses = mysqli_stmt_execute($stmtDelete);
            mysqli_stmt_close($stmtDelete);

            return (bool) $sukses;
        }
    } catch (Throwable $e) {
        return false;
    }
}

/* ==========================================================================
   Unggah Berkas Gambar & PDF
   ========================================================================== */

function upload_berkas($nama_input, $jenis)
{
    // Jika tidak ada file yang diunggah
    if (
        !isset($_FILES[$nama_input]) ||
        $_FILES[$nama_input]['error'] === UPLOAD_ERR_NO_FILE
    ) {
        return null;
    }

    $file = $_FILES[$nama_input];

    // Periksa kesalahan upload
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Gagal mengunggah file.');
    }

    // Batas ukuran file
    $batas = ($jenis === 'gambar')
        ? 5 * 1024 * 1024
        : 20 * 1024 * 1024;

    if ($file['size'] > $batas) {
        throw new Exception('Ukuran file terlalu besar.');
    }

    // Periksa MIME file
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    // Tentukan folder penyimpanan
    if ($jenis === 'gambar') {
        $tipe_diizinkan = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        $folder = __DIR__ . '/../uploads/gambar/';
        $lokasi_database = 'uploads/gambar/';

        if (!isset($tipe_diizinkan[$mime])) {
            throw new Exception('Format gambar tidak diizinkan.');
        }

        $ekstensi = $tipe_diizinkan[$mime];

    } elseif ($jenis === 'pdf') {
        $folder = __DIR__ . '/../dokumen/pdf/';
        $lokasi_database = 'dokumen/pdf/';

        // Periksa tanda pengenal PDF
        $isi_awal = file_get_contents(
            $file['tmp_name'],
            false,
            null,
            0,
            1024
        );

        if (
            $isi_awal === false ||
            strpos($isi_awal, '%PDF-') === false
        ) {
            throw new Exception('File yang diunggah bukan dokumen PDF yang valid.');
        }

        $ekstensi = 'pdf';

    } else {
        throw new Exception('Jenis file tidak valid.');
    }

    // Pastikan folder penyimpanan tersedia
    if (!is_dir($folder)) {
        throw new Exception('Folder penyimpanan file tidak ditemukan.');
    }

    // Buat nama file unik
    $nama_file = bin2hex(random_bytes(16)) . '.' . $ekstensi;
    $tujuan = $folder . $nama_file;

    // Simpan file
    if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
        throw new Exception('File gagal disimpan ke folder.');
    }

    return $lokasi_database . $nama_file;
}

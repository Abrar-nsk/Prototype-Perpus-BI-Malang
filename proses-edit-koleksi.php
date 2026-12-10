<?php
require_once 'lib/fungsi.php';

// Pastikan hanya admin yang dapat memproses perubahan
wajib_admin();

// Pastikan formulir dikirim menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    arahkan('kelola-koleksi.php');
}

// Validasi CSRF
if (!csrf_valid($_POST['csrf'] ?? '')) {
    set_flash('error', 'Permintaan tidak valid. Silakan coba kembali.');
    arahkan('kelola-koleksi.php');
}

// Ambil ID koleksi
$id = (int) ($_POST['id_koleksi'] ?? 0);

if ($id <= 0) {
    set_flash('error', 'ID koleksi tidak valid.');
    arahkan('kelola-koleksi.php');
}

// Ambil data gambar dan PDF lama menggunakan MySQLi
try {
    $sql_lama = "SELECT gambar, file_pdf
                 FROM koleksi
                 WHERE id_koleksi = ?
                 LIMIT 1";

    $stmt_lama = mysqli_prepare($db, $sql_lama);

    mysqli_stmt_bind_param($stmt_lama, "i", $id);
    mysqli_stmt_execute($stmt_lama);

    $result_lama = mysqli_stmt_get_result($stmt_lama);
    $data_lama = mysqli_fetch_assoc($result_lama);

    mysqli_stmt_close($stmt_lama);

} catch (mysqli_sql_exception $e) {
    set_flash('error', 'Gagal mengambil data koleksi.');
    arahkan('kelola-koleksi.php');
}

if (!$data_lama) {
    set_flash('error', 'Data koleksi tidak ditemukan.');
    arahkan('kelola-koleksi.php');
}

// Ambil data formulir
$nomor_inventaris = input_teks('nomor_inventaris');
$judul_koleksi = input_teks('judul_koleksi');
$kategori = input_teks('kategori');

$tahun_perolehan = input_teks('tahun_perolehan');
$tahun_terbit = input_teks('tahun_terbit');

$jenis_bahan = input_teks('jenis_bahan');
$pengarang = input_teks('pengarang');
$penerbit = input_teks('penerbit');
$bahasa = input_teks('bahasa');
$subjek = input_teks('subjek_kata_kunci');
$abstrak = input_teks('abstrak');
$nominal = input_teks('nominal');
$bahan_material = input_teks('bahan_material');

// Validasi data wajib
if ($nomor_inventaris === '' || $judul_koleksi === '') {
    set_flash('error', 'Nomor inventaris dan judul koleksi wajib diisi.');
    arahkan('edit-koleksi.php?id=' . $id);
}

// Validasi kategori
if (!in_array($kategori, ['Literatur', 'Mata Uang Bersejarah'], true)) {
    set_flash('error', 'Kategori koleksi tidak valid.');
    arahkan('edit-koleksi.php?id=' . $id);
}

// Cari ID kategori berdasarkan nama kategori
try {
    $sql_kategori = "SELECT id_kategori
                     FROM kategori_koleksi
                     WHERE nama_kategori = ?
                     LIMIT 1";

    $stmt_kategori = mysqli_prepare($db, $sql_kategori);

    mysqli_stmt_bind_param($stmt_kategori, "s", $kategori);
    mysqli_stmt_execute($stmt_kategori);

    $result_kategori = mysqli_stmt_get_result($stmt_kategori);
    $data_kategori = mysqli_fetch_assoc($result_kategori);

    mysqli_stmt_close($stmt_kategori);

    if (!$data_kategori) {
        set_flash('error', 'Kategori tidak ditemukan dalam database.');
        arahkan('edit-koleksi.php?id=' . $id);
    }

    $id_kategori = (int) $data_kategori['id_kategori'];

} catch (mysqli_sql_exception $e) {
    set_flash('error', 'Gagal mengambil data kategori.');
    arahkan('edit-koleksi.php?id=' . $id);
}

// Validasi tahun
foreach ([
    'Tahun perolehan' => $tahun_perolehan,
    'Tahun terbit' => $tahun_terbit
] as $nama => $tahun) {

    if ($tahun !== '' && (
        !preg_match('/^\d{4}$/', $tahun) ||
        (int) $tahun < 1901 ||
        (int) $tahun > 2155
    )) {
        set_flash('error', $nama . ' harus berupa tahun yang valid.');
        arahkan('edit-koleksi.php?id=' . $id);
    }
}

// Unggah gambar dan PDF baru jika dipilih
try {
    $gambar_baru = upload_berkas('gambar_file', 'gambar');
    $pdf_baru = upload_berkas('pdf_file', 'pdf');

    // Pertahankan file lama jika tidak ada file baru
    $gambar = $gambar_baru ?? $data_lama['gambar'];
    $file_pdf = $pdf_baru ?? $data_lama['file_pdf'];

} catch (Exception $e) {
    set_flash('error', $e->getMessage());
    arahkan('edit-koleksi.php?id=' . $id);
}

// Ubah input kosong menjadi NULL
$tahun_perolehan = $tahun_perolehan === '' ? null : (int) $tahun_perolehan;
$tahun_terbit = $tahun_terbit === '' ? null : (int) $tahun_terbit;

$gambar = $gambar === '' ? null : $gambar;
$file_pdf = $file_pdf === '' ? null : $file_pdf;
$jenis_bahan = $jenis_bahan === '' ? null : $jenis_bahan;
$pengarang = $pengarang === '' ? null : $pengarang;
$penerbit = $penerbit === '' ? null : $penerbit;
$bahasa = $bahasa === '' ? null : $bahasa;
$subjek = $subjek === '' ? null : $subjek;
$abstrak = $abstrak === '' ? null : $abstrak;
$nominal = $nominal === '' ? null : $nominal;
$bahan_material = $bahan_material === '' ? null : $bahan_material;

// Perbarui data koleksi menggunakan MySQLi
try {
    $sql = "UPDATE koleksi SET
                nomor_inventaris = ?,
                judul_koleksi = ?,
                tahun_perolehan = ?,
                id_kategori = ?,
                gambar = ?,
                file_pdf = ?,
                jenis_bahan = ?,
                pengarang = ?,
                penerbit = ?,
                tahun_terbit = ?,
                bahasa = ?,
                subjek_kata_kunci = ?,
                abstrak = ?,
                nominal = ?,
                bahan_material = ?
            WHERE id_koleksi = ?";

    $stmt = mysqli_prepare($db, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssisssssssssssi",
        $nomor_inventaris,
        $judul_koleksi,
        $tahun_perolehan,
        $id_kategori,
        $gambar,
        $file_pdf,
        $jenis_bahan,
        $pengarang,
        $penerbit,
        $tahun_terbit,
        $bahasa,
        $subjek,
        $abstrak,
        $nominal,
        $bahan_material,
        $id
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    set_flash('sukses', 'Data koleksi berhasil diperbarui.');
    arahkan('kelola-koleksi.php');

} catch (mysqli_sql_exception $e) {

    if ($e->getCode() === 1062) {
        set_flash('error', 'Nomor inventaris sudah digunakan oleh koleksi lain.');
    } else {
        set_flash('error', 'Terjadi kesalahan saat memperbarui data koleksi.');
    }

    arahkan('edit-koleksi.php?id=' . $id);
}

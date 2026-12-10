<?php
require_once 'lib/fungsi.php';

// Pastikan hanya admin yang dapat memproses data
wajib_admin();

// Pastikan formulir dikirim menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    arahkan('kelola-koleksi.php');
}

// Validasi token CSRF
if (!csrf_valid($_POST['csrf'] ?? '')) {
    set_flash('error', 'Permintaan tidak valid. Silakan coba kembali.');
    arahkan('tambah-koleksi.php');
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
    arahkan('tambah-koleksi.php');
}

// Validasi kategori
if (!in_array($kategori, ['Literatur', 'Mata Uang Bersejarah'], true)) {
    set_flash('error', 'Kategori koleksi tidak valid.');
    arahkan('tambah-koleksi.php');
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
        arahkan('tambah-koleksi.php');
    }
}

// Cari ID kategori menggunakan MySQLi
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
        arahkan('tambah-koleksi.php');
    }

    $id_kategori = (int) $data_kategori['id_kategori'];

} catch (mysqli_sql_exception $e) {
    set_flash('error', 'Gagal mengambil data kategori.');
    arahkan('tambah-koleksi.php');
}

// Unggah gambar dan PDF
try {
    $gambar = upload_berkas('gambar_file', 'gambar');
    $file_pdf = upload_berkas('pdf_file', 'pdf');

} catch (Exception $e) {
    set_flash('error', $e->getMessage());
    arahkan('tambah-koleksi.php');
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

// Simpan data koleksi menggunakan MySQLi
try {
    $sql = "INSERT INTO koleksi (
                nomor_inventaris,
                judul_koleksi,
                tahun_perolehan,
                id_kategori,
                gambar,
                file_pdf,
                jenis_bahan,
                pengarang,
                penerbit,
                tahun_terbit,
                bahasa,
                subjek_kata_kunci,
                abstrak,
                nominal,
                bahan_material
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($db, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssisssssssssss",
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
        $bahan_material
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    set_flash('sukses', 'Koleksi berhasil ditambahkan.');
    arahkan('kelola-koleksi.php');

} catch (mysqli_sql_exception $e) {
    if ($e->getCode() === 1062) {
        set_flash('error', 'Nomor inventaris sudah digunakan. Gunakan nomor lain.');
    } else {
        set_flash('error', 'Terjadi kesalahan saat menyimpan koleksi.');
    }

    arahkan('tambah-koleksi.php');
}

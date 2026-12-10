<?php
require_once 'lib/fungsi.php';

// Koleksi dipilih lewat ?id=...; tanpa id, tampilkan koleksi pertama
$id   = isset($_GET['id']) && is_string($_GET['id']) && $_GET['id'] !== '' ? $_GET['id'] : '1';
$buku = cari_literatur($id);

// Jika tidak ditemukan dengan ID default, ambil koleksi literatur pertama yang tersedia di database
if ($buku === null && !isset($_GET['id'])) {
    $semua = daftar_literatur();
    if (!empty($semua)) {
        $buku = reset($semua);
        $id   = (string) $buku['id_koleksi'];
    }
}

if ($buku === null) {
    set_flash('error', 'Koleksi yang Anda cari tidak ditemukan.');
    arahkan('katalog-literatur.php');
}

$login     = sudah_login();
$sudah_fav = $login && is_favorit($id);

$judul_halaman = $buku['judul'] . ' | Detail Koleksi | Perpustakaan BI Malang';
include 'layout/header.php';
?>

    <!-- Konten Utama -->
    <main class="detail-container">
        <?php tampil_flash(); ?>

        <!-- Search Bar -->
        <section class="search-section">
            <h3>Pencarian Koleksi</h3>
            <form action="pencarian.php" method="GET" class="search-box">
                <input type="text" name="q" placeholder="Masukkan judul, pengarang, atau subjek...">
                <select name="bidang">
                    <option value="semua">Semua Bidang</option>
                    <option value="judul">Judul</option>
                    <option value="pengarang">Pengarang</option>
                    <option value="subjek">Subjek</option>
                    <option value="penerbit">Penerbit</option>
                </select>
                <button type="submit">Cari</button>
            </form>
        </section>

        <!-- Layout Utama: Abstrak, Metadata, Sidebar -->
        <div class="detail-layout">
            <!-- Kolom Kiri -->
            <div class="detail-main-content">
                <!-- Abstrak Koleksi -->
                <section class="content-block">
                    <h2>Abstrak Koleksi</h2>
                    <div class="abstract-body">
                        <?php
                        $gambar_path = (string) ($buku['gambar'] ?? '');
                        $gambar_full = __DIR__ . '/' . $gambar_path;
                        if ($gambar_path !== '' && is_file($gambar_full)): ?>
                            <div class="cover-placeholder">
                                <img src="<?= e($gambar_path) ?>" alt="Cover <?= e($buku['judul']) ?>">
                            </div>
                        <?php else: ?>
                            <div class="cover-placeholder">
                                <span><?= e(mb_substr($buku['judul'], 0, 2)) ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="abstract-text">
                            <h3><?= e($buku['judul']) ?></h3>
                            <p><?= trim((string) ($buku['abstrak'] ?? '')) !== '' ? e($buku['abstrak']) : 'Abstrak koleksi belum tersedia.' ?></p>
                        </div>
                    </div>
                </section>

                <!-- Informasi Metadata -->
                <section class="content-block">
                    <h2>Informasi Metadata</h2>
                    <table class="metadata-table">
                        <tr>
                            <th>Judul Utama</th>
                            <td><?= e($buku['judul']) ?></td>
                        </tr>
                        <tr>
                            <th>Jenis Bahan</th>
                            <td><?= tampil_nilai($buku['jenis'] ?? null) ?></td>
                        </tr>
                        <tr>
                            <th>Pengarang</th>
                            <td><?= tampil_nilai($buku['pengarang'] ?? null) ?></td>
                        </tr>
                        <tr>
                            <th>Penerbit</th>
                            <td><?= tampil_nilai($buku['penerbit'] ?? null) ?></td>
                        </tr>
                        <tr>
                            <th>Tahun Terbit</th>
                            <td><?= tampil_nilai($buku['tahun'] ?? null) ?></td>
                        </tr>
                        <tr>
                            <th>Bahasa</th>
                            <td><?= tampil_nilai($buku['bahasa'] ?? null) ?></td>
                        </tr>
                        <tr>
                            <th>Subjek / Kata Kunci</th>
                            <td><?= tampil_nilai($buku['subjek'] ?? null) ?></td>
                        </tr>
                    </table>
                </section>
            </div>

            <!-- Sidebar -->
            <aside class="detail-sidebar">
                <div class="action-box">
                    <?php if ($login && !empty($buku['file_pdf'])): ?>
                        <a href="download-pdf.php?id=<?= e($id) ?>" class="action-btn">Download PDF</a>
                    <?php elseif (!$login): ?>
                        <a href="login.php" class="action-btn">Login untuk Download PDF</a>
                    <?php else: ?>
                        <button type="button" class="action-btn" disabled>PDF Belum Tersedia</button>
                    <?php endif; ?>

                    <!-- Favorit -->
                    <?php if ($login): ?>
                        <form action="proses_favorit.php" method="POST">
                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="id" value="<?= e($id) ?>">
                            <input type="hidden" name="aksi" value="<?= $sudah_fav ? 'hapus' : 'tambah' ?>">
                            <button type="submit" class="action-btn<?= $sudah_fav ? ' aktif' : '' ?>">
                                <?= $sudah_fav ? '★ Hapus dari Favorit' : 'Tambahkan ke Favorit' ?>
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="login.php" class="action-btn">Login untuk Menambahkan ke Favorit</a>
                    <?php endif; ?>
                </div>
            </aside>
        </div>

        <!-- Navigasi Kembali -->
        <div class="detail-navigation">
            <a href="index.php" class="back-btn">← Kembali ke Beranda</a>
            <a href="katalog-literatur.php" class="back-btn">← Kembali ke Katalog</a>
        </div>
    </main>

<?php include 'layout/footer.php'; ?>

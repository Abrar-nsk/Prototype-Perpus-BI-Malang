<?php
require_once 'lib/fungsi.php';

// Koleksi dipilih lewat ?id=...; tanpa id kembali ke katalog mata uang
$id   = isset($_GET['id']) && is_string($_GET['id']) ? $_GET['id'] : '';
$uang = ($id !== '') ? cari_mata_uang($id) : null;

if ($uang === null) {
    set_flash('error', 'Koleksi mata uang yang Anda cari tidak ditemukan.');
    arahkan('Koleksi_mata_uang.php');
}

$login     = sudah_login();
$sudah_fav = $login && is_favorit($id);

$judul_halaman = $uang['judul'] . ' | Detail Mata Uang | Perpustakaan BI Malang';
include 'layout/header.php';
?>

    <!-- Konten Utama -->
    <main class="detail-container">
        <?php tampil_flash(); ?>

        <!-- Search Bar -->
        <section class="search-section">
            <h3>Pencarian Koleksi</h3>
            <form action="pencarian.php" method="GET" class="search-box">
                <input type="text" name="q" placeholder="Masukkan judul, nominal, atau subjek...">
                <select name="bidang">
                    <option value="semua">Semua Bidang</option>
                    <option value="judul">Judul</option>
                    <option value="nominal">Nominal</option>
                    <option value="subjek">Subjek</option>
                    <option value="penerbit">Penerbit</option>
                </select>
                <button type="submit">Cari</button>
            </form>
        </section>

        <!-- Layout Utama: Deskripsi, Metadata, Sidebar -->
        <div class="detail-layout">
            <!-- Kolom Kiri -->
            <div class="detail-main-content">
                <!-- Deskripsi Koleksi -->
                <section class="content-block">
                    <h2>Deskripsi Koleksi</h2>
                    <div class="abstract-body">
                        <?php
                        $gambar_path = (string) ($uang['gambar'] ?? '');
                        $gambar_full = __DIR__ . '/' . $gambar_path;
                        if ($gambar_path !== '' && file_exists($gambar_full)): ?>
                            <div class="cover-placeholder">
                                <img src="<?= e($gambar_path) ?>" alt="Foto <?= e($uang['judul']) ?>">
                            </div>
                        <?php else: ?>
                            <div class="cover-placeholder">
                                <span><?= e(mb_substr($uang['judul'], 0, 2)) ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="abstract-text">
                            <h3><?= e($uang['judul']) ?></h3>
                            <p><?= trim((string) ($uang['abstrak'] ?? '')) !== '' ? e($uang['abstrak']) : 'Deskripsi koleksi belum tersedia.' ?></p>
                        </div>
                    </div>
                </section>

                <!-- Informasi Metadata -->
                <section class="content-block">
                    <h2>Informasi Metadata</h2>
                    <table class="metadata-table">
                        <tr>
                            <th>Judul Utama</th>
                            <td><?= e($uang['judul']) ?></td>
                        </tr>
                        <tr>
                            <th>Nomor Inventaris</th>
                            <td><?= tampil_nilai($uang['nomor_inventaris'] ?? null) ?></td>
                        </tr>
                        <tr>
                            <th>Jenis Bahan</th>
                            <td><?= tampil_nilai($uang['jenis']) ?></td>
                        </tr>
                        <tr>
                            <th>Nominal</th>
                            <td><?= tampil_nilai($uang['nominal'] ?? null) ?></td>
                        </tr>
                        <tr>
                            <th>Bahan / Material</th>
                            <td><?= tampil_nilai($uang['bahan_material'] ?? null) ?></td>
                        </tr>
                        <tr>
                            <th>Ukuran</th>
                            <td><?= tampil_nilai($uang['ukuran'] ?? null) ?></td>
                        </tr>
                        <tr>
                            <th>Penerbit</th>
                            <td><?= tampil_nilai($uang['penerbit']) ?></td>
                        </tr>
                        <tr>
                            <th>Tahun Emisi</th>
                            <td><?= tampil_nilai($uang['tahun']) ?></td>
                        </tr>
                        <tr>
                            <th>Bahasa</th>
                            <td><?= tampil_nilai($uang['bahasa']) ?></td>
                        </tr>
                        <tr>
                            <th>Subjek / Kata Kunci</th>
                            <td><?= tampil_nilai($uang['subjek']) ?></td>
                        </tr>
                    </table>
                </section>
            </div>

            <!-- Sidebar -->
            <aside class="detail-sidebar">
                <div class="action-box">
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
            <a href="Koleksi_mata_uang.php" class="back-btn">← Kembali ke Mata Uang</a>
        </div>
    </main>

<?php include 'layout/footer.php'; ?>

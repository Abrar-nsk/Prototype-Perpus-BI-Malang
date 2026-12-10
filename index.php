<?php
require_once 'lib/fungsi.php';

$judul_halaman = 'Perpustakaan BI Malang';
$koleksi       = daftar_koleksi();

include 'layout/header.php';
?>

    <!-- Konten Utama -->
    <main class="main-content-box">
        <?php tampil_flash(); ?>

        <!-- Deskripsi Perpustakaan -->
        <div class="description-section">
            <h2>Selamat Datang di Perpustakaan Digital BI Malang</h2>
            <?php if (sudah_login()): ?>
                <?php if (is_admin()): ?>
                    <p><strong>Halo, <?= e($_SESSION['pengguna']['nama']) ?>!</strong> Anda masuk sebagai <strong>Administrator Perpustakaan</strong> (Menu Kelola Koleksi aktif).</p>
                <?php else: ?>
                    <p><strong>Halo, <?= e($_SESSION['pengguna']['nama']) ?>!</strong> Anda masuk sebagai anggota kategori <?= e($_SESSION['pengguna']['kategori']) ?>.</p>
                <?php endif; ?>
            <?php endif; ?>
            <p>Perpustakaan Digital BI Malang menyediakan akses informasi koleksi literatur ekonomi dan moneter serta mata uang bersejarah untuk mendukung pembelajaran, penelitian, dan peningkatan literasi masyarakat. Telusuri katalog, temukan referensi, dan akses dokumen digital yang tersedia sesuai kebutuhan Anda.</p>
        </div>

        <!-- Search Bar -->
        <section class="search-section">
            <h3>Pencarian Koleksi</h3>
            <form action="pencarian.php" method="GET" class="search-box">
                <input type="text" name="q" placeholder="Masukkan judul, pengarang, subjek, atau kata kunci...">
                <select name="bidang">
                    <option value="semua">Semua Bidang</option>
                    <option value="judul">Judul</option>
                    <option value="pengarang">Pengarang</option>
                    <option value="subjek">Subjek</option>
                    <option value="penerbit">Penerbit</option>
                    <option value="nominal">Nominal</option>
                </select>
                <select name="kategori">
                    <option value="semua">Semua Kategori</option>
                    <option value="Literatur">Literatur</option>
                    <option value="Mata Uang Bersejarah">Mata Uang Bersejarah</option>
                </select>
                <button type="submit">Cari</button>
            </form>
        </section>

        <!-- Judul Bagian -->
        <h3 class="section-title">Koleksi Unggulan</h3>

        <!-- Kartu Koleksi Sejajar Horizontal -->
        <div class="collection-grid">
            <?php foreach ($koleksi as $item): ?>
                <div class="collection-card">
                    <div class="card-img-box">
                        <?php
                        $gambar_path = (string) ($item['gambar'] ?? '');
                        $gambar_full = __DIR__ . '/' . $gambar_path;
                        if ($gambar_path !== '' && is_file($gambar_full)): ?>
                            <img src="<?= e($gambar_path) ?>" alt="<?= e($item['alt']) ?>">
                        <?php else: ?>
                            <div class="cover-placeholder">
                                <span><?= e(mb_substr($item['judul'], 0, 2)) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <p class="card-title"><?= e($item['judul']) ?></p>
                    <a href="<?= e(url_detail($item)) ?>" class="detail-link">Lihat Metadata / Detail</a>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

<?php include 'layout/footer.php'; ?>

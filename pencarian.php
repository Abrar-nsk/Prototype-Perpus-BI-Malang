<?php
require_once 'lib/fungsi.php';

$q        = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$bidang   = isset($_GET['bidang']) && is_string($_GET['bidang']) ? trim($_GET['bidang']) : 'semua';
$kategori = isset($_GET['kategori']) && is_string($_GET['kategori']) ? trim($_GET['kategori']) : 'semua';

$hasil = cari_semua_koleksi($q, $bidang, $kategori);
$total = count($hasil);

$judul_halaman = 'Pencarian Koleksi | Perpustakaan BI Malang';
include 'layout/header.php';
?>

    <!-- Konten Utama -->
    <main>
        <h2>Pencarian Koleksi</h2>
        <p class="intro">Cari dan temukan koleksi literatur ekonomi maupun mata uang bersejarah di Perpustakaan Bank Indonesia Malang.</p>

        <?php tampil_flash(); ?>

        <!-- Search Bar -->
        <section class="search-section">
            <h3>Pencarian Koleksi</h3>
            <form action="pencarian.php" method="GET" class="search-box">
                <input type="text" name="q" value="<?= e($q) ?>" placeholder="Masukkan judul, pengarang, subjek, atau kata kunci...">
                <select name="bidang">
                    <option value="semua"<?= $bidang === 'semua' ? ' selected' : '' ?>>Semua Bidang</option>
                    <option value="judul"<?= $bidang === 'judul' ? ' selected' : '' ?>>Judul</option>
                    <option value="pengarang"<?= $bidang === 'pengarang' ? ' selected' : '' ?>>Pengarang</option>
                    <option value="subjek"<?= $bidang === 'subjek' ? ' selected' : '' ?>>Subjek</option>
                    <option value="penerbit"<?= $bidang === 'penerbit' ? ' selected' : '' ?>>Penerbit</option>
                    <option value="nominal"<?= $bidang === 'nominal' ? ' selected' : '' ?>>Nominal</option>
                </select>
                <select name="kategori">
                    <option value="semua"<?= $kategori === 'semua' ? ' selected' : '' ?>>Semua Kategori</option>
                    <option value="Literatur"<?= $kategori === 'Literatur' ? ' selected' : '' ?>>Literatur</option>
                    <option value="Mata Uang Bersejarah"<?= $kategori === 'Mata Uang Bersejarah' ? ' selected' : '' ?>>Mata Uang Bersejarah</option>
                </select>
                <button type="submit">Cari</button>
            </form>
        </section>

        <!-- Hasil Pencarian -->
        <section class="collection-section">
            <div class="result-info">
                <?php if ($q !== ''): ?>
                    Menemukan <strong><?= $total ?></strong> koleksi untuk kata kunci &ldquo;<strong><?= e($q) ?></strong>&rdquo;
                <?php else: ?>
                    Menampilkan seluruh koleksi yang tersedia (<strong><?= $total ?></strong> koleksi)
                <?php endif; ?>
            </div>

            <?php if ($total === 0): ?>
                <div class="favorit-kosong" style="background-color: #fafafa; border: 1px dashed #d2d2d2; border-radius: 6px; padding: 40px 20px; text-align: center; margin-top: 20px;">
                    <p style="font-size: 1.1rem; color: #555; margin-bottom: 10px;">Tidak ada koleksi yang cocok dengan pencarian Anda.</p>
                    <p style="color: #777; font-size: 0.9rem;">Coba gunakan kata kunci yang lebih umum, periksa ejaan, atau pilih opsi pencarian "Semua Bidang" &amp; "Semua Kategori".</p>
                    <a href="pencarian.php" class="detail-link" style="margin-top: 15px;">Tampilkan Semua Koleksi</a>
                </div>
            <?php else: ?>
                <!-- Grid Koleksi -->
                <div class="collection-grid">
                    <?php foreach ($hasil as $item): ?>
                        <article class="collection-card">
                            <div class="cover">
                                <?php
                                $gambar_path = (string) ($item['gambar'] ?? '');
                                $gambar_full = __DIR__ . '/' . $gambar_path;
                                if ($gambar_path !== '' && file_exists($gambar_full)): ?>
                                    <img src="<?= e($gambar_path) ?>" alt="Cover <?= e($item['judul']) ?>">
                                <?php else: ?>
                                    <div class="cover-placeholder">
                                        <span><?= e(mb_substr($item['judul'], 0, 2)) ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="card-details">
                                <h3><?= e($item['judul']) ?></h3>
                                <div class="metadata">
                                    <p><strong>Kategori:</strong> <?= e($item['kategori']) ?></p>
                                    <p><strong>Jenis:</strong> <?= tampil_nilai($item['jenis'] ?? null) ?></p>
                                    <?php if ($item['kategori'] === 'Literatur'): ?>
                                        <p><strong>Pengarang:</strong> <?= tampil_nilai($item['pengarang'] ?? null) ?></p>
                                        <p><strong>Tahun:</strong> <?= tampil_nilai($item['tahun'] ?? null) ?></p>
                                    <?php else: ?>
                                        <p><strong>Nominal:</strong> <?= tampil_nilai($item['nominal'] ?? null) ?></p>
                                        <p><strong>Tahun Emisi:</strong> <?= tampil_nilai($item['tahun'] ?? null) ?></p>
                                    <?php endif; ?>
                                </div>
                                <a href="<?= e(url_detail($item)) ?>" class="detail-link">Lihat Metadata / Detail</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>

<?php include 'layout/footer.php'; ?>

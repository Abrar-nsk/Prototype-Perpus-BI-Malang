<?php
require_once 'lib/fungsi.php';

// Halaman ini hanya untuk anggota yang sudah login
wajib_login('Silakan login terlebih dahulu untuk melihat daftar favorit Anda.');

$judul_halaman = 'Favorit Saya | Perpustakaan BI Malang';

// ITERATION: kumpulkan data lengkap tiap koleksi favorit
$favorit = [];
foreach (daftar_favorit() as $id) {
    $item = cari_koleksi($id);
    if ($item !== null) {
        $favorit[$id] = $item;
    }
}

include 'layout/header.php';
?>

    <!-- Konten Utama -->
    <main>
        <h2>Favorit Saya</h2>
        <p class="intro">Daftar koleksi yang Anda simpan, <?= e($_SESSION['pengguna']['nama']) ?>.</p>

        <?php tampil_flash(); ?>

        <?php if (empty($favorit)): ?>
            <div class="favorit-kosong">
                <p>Anda belum menambahkan koleksi ke favorit.</p>
                <a href="katalog-literatur.php" class="detail-link">Telusuri Katalog Literatur</a>
            </div>
        <?php else: ?>
            <div class="result-info">
                Anda memiliki <strong><?= count($favorit) ?></strong> koleksi favorit
            </div>

            <div class="collection-grid">
                <?php foreach ($favorit as $id => $buku): ?>
                    <article class="collection-card">
                        <div class="cover">
                            <?php
                            $gambar_path = (string) ($buku['gambar'] ?? '');
                            $gambar_full = __DIR__ . '/' . $gambar_path;
                            if ($gambar_path !== '' && is_file($gambar_full)): ?>
                                <img src="<?= e($gambar_path) ?>" alt="sampul buku">
                            <?php else: ?>
                                <div class="cover-placeholder">
                                    <span><?= e(mb_substr($buku['judul'], 0, 2)) ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="card-details">
                            <h3><?= e($buku['judul']) ?></h3>
                            <div class="metadata">
                                <p><strong>Jenis Bahan:</strong> <?= e($buku['jenis']) ?></p>
                                <?php if ($buku['kategori'] === 'Mata Uang Bersejarah'): ?>
                                    <p><strong>Nominal:</strong> <?= tampil_nilai($buku['nominal'] ?? null) ?></p>
                                    <p><strong>Tahun Emisi:</strong> <?= tampil_nilai($buku['tahun']) ?></p>
                                <?php else: ?>
                                    <p><strong>Pengarang:</strong> <?= e($buku['pengarang']) ?></p>
                                    <p><strong>Tahun:</strong> <?= e($buku['tahun']) ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="favorit-aksi">
                                <a href="<?= e(url_detail($buku)) ?>" class="detail-link">Lihat Detail</a>
                                <form action="proses_favorit.php" method="POST">
                                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="id" value="<?= e($id) ?>">
                                    <input type="hidden" name="aksi" value="hapus">
                                    <input type="hidden" name="kembali" value="favorit">
                                    <button type="submit" class="btn-hapus-favorit">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

<?php include 'layout/footer.php'; ?>

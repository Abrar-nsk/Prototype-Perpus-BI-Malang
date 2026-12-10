<?php
require_once 'lib/fungsi.php';

$judul_halaman = 'Katalog Literatur | Perpustakaan BI Malang';

// Mengambil data literatur menggunakan MySQLi
// Kategori diambil dari tabel kategori_koleksi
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
            k.abstrak
        FROM koleksi AS k
        INNER JOIN kategori_koleksi AS kk
            ON k.id_kategori = kk.id_kategori
        WHERE kk.nama_kategori = 'Literatur'
        ORDER BY k.id_koleksi DESC";

$hasil_literatur = mysqli_query($db, $sql);

if (!$hasil_literatur) {
    die('Gagal mengambil data literatur: ' . mysqli_error($db));
}

// Membaca hasil query menggunakan mysqli_fetch_assoc()
$literatur = [];

while ($row = mysqli_fetch_assoc($hasil_literatur)) {
    $literatur[$row['id_koleksi']] = $row;
}

mysqli_free_result($hasil_literatur);

include 'layout/header.php';
?>

    <!-- Konten Utama -->
    <main>
        <h2>Katalog Literatur</h2>
        <p class="intro">Telusuri berbagai koleksi literatur ekonomi dan moneter yang tersedia di Perpustakaan Bank Indonesia Malang.</p>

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
                <input type="hidden" name="kategori" value="Literatur">
                <button type="submit">Cari</button>
            </form>
        </section>

        <!-- Koleksi Grid 3 Kolom -->
        <section class="collection-section">
            <div class="result-info">
                Menampilkan <strong>1–<?= count($literatur) ?></strong> dari <strong><?= count($literatur) ?></strong> koleksi literatur
            </div>

            <!-- Container Grid Sejajar -->
            <div class="collection-grid">
                <?php foreach ($literatur as $id => $buku): ?>
                    <article class="collection-card">
                        <div class="cover">
                            <?php
                            $gambar_path = (string) ($buku['gambar'] ?? '');
                            $gambar_full = __DIR__ . '/' . $gambar_path;

                            if ($gambar_path !== '' && file_exists($gambar_full)): ?>
                                <img src="<?= e($gambar_path) ?>" alt="Cover <?= e($buku['judul']) ?>">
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
                                <p><strong>Pengarang:</strong> <?= e($buku['pengarang']) ?></p>
                                <p><strong>Penerbit:</strong> <?= e($buku['penerbit']) ?></p>
                                <p><strong>Tahun:</strong> <?= e($buku['tahun']) ?></p>
                            </div>
                            <a href="detail-koleksi.php?id=<?= e(urlencode((string) $id)) ?>" class="detail-link">Lihat Metadata / Detail</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- Tombol Navigasi Halaman -->
            <div class="pagination">
                <a href="#" class="page-btn disabled">&laquo; Sebelumnya</a>
                <a href="katalog-literatur.php" class="page-num active">1</a>
                <a href="#" class="page-btn disabled">Selanjutnya &raquo;</a>
            </div>
        </section>
    </main>

<?php include 'layout/footer.php'; ?>

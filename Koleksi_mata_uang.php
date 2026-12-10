<?php
require_once 'lib/fungsi.php';

$judul_halaman = 'Mata Uang Bersejarah | Perpustakaan BI Malang';

// Mengambil data mata uang menggunakan MySQLi
// Kategori diambil dari tabel kategori_koleksi
$sql = "SELECT
            k.id_koleksi,
            k.judul_koleksi AS judul,
            k.gambar,
            k.jenis_bahan AS jenis,
            k.nominal,
            k.penerbit,
            k.tahun_terbit AS tahun
        FROM koleksi AS k
        INNER JOIN kategori_koleksi AS kk
            ON k.id_kategori = kk.id_kategori
        WHERE kk.nama_kategori = 'Mata Uang Bersejarah'
        ORDER BY k.id_koleksi DESC";

$hasil_mata_uang = mysqli_query($db, $sql);

if (!$hasil_mata_uang) {
    die('Gagal mengambil data mata uang: ' . mysqli_error($db));
}

// Membaca hasil query menggunakan mysqli_fetch_assoc()
$mata_uang = [];

while ($row = mysqli_fetch_assoc($hasil_mata_uang)) {
    $mata_uang[$row['id_koleksi']] = $row;
}

mysqli_free_result($hasil_mata_uang);

include 'layout/header.php';
?>

    <!-- Konten Utama -->
    <main>
        <h2>Koleksi Mata Uang Bersejarah</h2>
        <p class="intro">Telusuri koleksi uang koin dan uang kertas bersejarah yang tersedia di Perpustakaan Bank Indonesia Malang.</p>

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
                <input type="hidden" name="kategori" value="Mata Uang Bersejarah">
                <button type="submit">Cari</button>
            </form>
        </section>

        <!-- Koleksi Grid 3 Kolom -->
        <section class="collection-section">
            <div class="result-info">
                <?php if (empty($mata_uang)): ?>
                    Belum ada koleksi mata uang bersejarah yang tersedia.
                <?php else: ?>
                    Menampilkan <strong>1–<?= count($mata_uang) ?></strong> dari <strong><?= count($mata_uang) ?></strong> koleksi mata uang bersejarah
                <?php endif; ?>
            </div>

            <!-- Container Grid Sejajar -->
            <div class="collection-grid">
                <?php foreach ($mata_uang as $id => $uang): ?>
                    <article class="collection-card">
                        <div class="cover">
                            <?php
                            $gambar_path = (string) ($uang['gambar'] ?? '');
                            $gambar_full = __DIR__ . '/' . $gambar_path;

                            if ($gambar_path !== '' && file_exists($gambar_full)): ?>
                                <img src="<?= e($gambar_path) ?>" alt="Foto <?= e($uang['judul']) ?>">
                            <?php else: ?>
                                <div class="cover-placeholder">
                                    <span><?= e(mb_substr($uang['judul'], 0, 2)) ?></span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="card-details">
                            <h3><?= e($uang['judul']) ?></h3>
                            <div class="metadata">
                                <p><strong>Jenis Bahan:</strong> <?= tampil_nilai($uang['jenis']) ?></p>
                                <p><strong>Nominal:</strong> <?= tampil_nilai($uang['nominal'] ?? null) ?></p>
                                <p><strong>Penerbit:</strong> <?= tampil_nilai($uang['penerbit']) ?></p>
                                <p><strong>Tahun Emisi:</strong> <?= tampil_nilai($uang['tahun']) ?></p>
                            </div>
                            <a href="detail-mata-uang.php?id=<?= e(urlencode((string) $id)) ?>" class="detail-link">Lihat Metadata / Detail</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- Tombol Navigasi Halaman -->
            <div class="pagination">
                <a href="#" class="page-btn disabled">&laquo; Sebelumnya</a>
                <a href="Koleksi_mata_uang.php" class="page-num active">1</a>
                <a href="#" class="page-btn disabled">Selanjutnya &raquo;</a>
            </div>
        </section>
    </main>

<?php include 'layout/footer.php'; ?>

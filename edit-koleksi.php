<?php
require_once 'lib/fungsi.php';

// Pastikan hanya admin yang dapat mengakses
wajib_admin();

// Ambil ID koleksi dari URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)
    ?: (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    set_flash('error', 'ID koleksi tidak valid.');
    arahkan('kelola-koleksi.php');
}

// Ambil data koleksi beserta nama kategori menggunakan MySQLi
try {
    $sql = "SELECT
                k.*,
                kk.nama_kategori AS kategori
            FROM koleksi AS k
            INNER JOIN kategori_koleksi AS kk
                ON k.id_kategori = kk.id_kategori
            WHERE k.id_koleksi = ?
            LIMIT 1";

    $stmt = mysqli_prepare($db, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $item = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

} catch (mysqli_sql_exception $e) {
    set_flash('error', 'Gagal mengambil data koleksi.');
    arahkan('kelola-koleksi.php');
}

if (!$item) {
    set_flash('error', 'Data koleksi tidak ditemukan.');
    arahkan('kelola-koleksi.php');
}

$judul_halaman = 'Edit Koleksi | Perpustakaan BI Malang';

include 'layout/header.php';
?>

<main class="container form-koleksi-page">

    <div class="form-koleksi-header">
        <h1>Edit Koleksi</h1>
        <p>Ubah informasi koleksi berikut di dalam database.</p>
    </div>

    <?php tampil_flash(); ?>

    <form class="form-koleksi"
          action="proses-edit-koleksi.php"
          method="POST"
          enctype="multipart/form-data">

        <input type="hidden" name="csrf"
               value="<?= e(csrf_token()) ?>">

        <input type="hidden" name="id_koleksi"
               value="<?= (int) $item['id_koleksi'] ?>">

        <div class="form-koleksi-section">
            <h2>Informasi Utama Koleksi</h2>

            <div class="form-koleksi-grid">

                <div class="form-koleksi-group">
                    <label>Nomor Inventaris <span style="color: #dc3545;">*</span></label>
                    <input type="text"
                           name="nomor_inventaris"
                           value="<?= e($item['nomor_inventaris']) ?>"
                           placeholder="Contoh: LIT-004"
                           required>
                </div>

                <div class="form-koleksi-group">
                    <label>Judul Koleksi <span style="color: #dc3545;">*</span></label>
                    <input type="text"
                           name="judul_koleksi"
                           value="<?= e($item['judul_koleksi']) ?>"
                           placeholder="Masukkan judul koleksi"
                           required>
                </div>

                <div class="form-koleksi-group">
                    <label>Kategori Koleksi <span style="color: #dc3545;">*</span></label>

                    <select name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>

                        <option value="Literatur"
                            <?= ($item['kategori'] === 'Literatur') ? 'selected' : '' ?>>
                            Literatur
                        </option>

                        <option value="Mata Uang Bersejarah"
                            <?= ($item['kategori'] === 'Mata Uang Bersejarah') ? 'selected' : '' ?>>
                            Mata Uang Bersejarah
                        </option>
                    </select>
                </div>

                <div class="form-koleksi-group">
                    <label>Tahun Perolehan</label>
                    <input type="number"
                           name="tahun_perolehan"
                           min="1901"
                           max="2155"
                           value="<?= e($item['tahun_perolehan'] ?? '') ?>"
                           placeholder="Contoh: 2021">
                </div>

            </div>
        </div>

        <div class="form-koleksi-section">
            <h2>File dan Dokumentasi</h2>

            <div class="form-koleksi-grid">

                <div class="form-koleksi-group">
                    <label>Gambar Koleksi</label>
                    <input type="file"
                           name="gambar_file"
                           accept=".jpg,.jpeg,.png,.webp">

                    <small>
                        <?php if (!empty($item['gambar'])): ?>
                            File saat ini:
                            <strong><?= e(basename($item['gambar'])) ?></strong>
                            (Pilih file baru jika ingin mengganti).
                        <?php else: ?>
                            Format JPG, PNG, atau WEBP. Maksimal 5 MB.
                        <?php endif; ?>
                    </small>
                </div>

                <div class="form-koleksi-group">
                    <label>File PDF</label>
                    <input type="file"
                           name="pdf_file"
                           accept=".pdf">

                    <small>
                        <?php if (!empty($item['file_pdf'])): ?>
                            File saat ini:
                            <strong><?= e(basename($item['file_pdf'])) ?></strong>
                            (Pilih file baru jika ingin mengganti).
                        <?php else: ?>
                            Format PDF. Maksimal 20 MB.
                        <?php endif; ?>
                    </small>
                </div>

            </div>
        </div>

        <div class="form-koleksi-section">
            <h2>Metadata Koleksi</h2>

            <div class="form-koleksi-grid">

                <div class="form-koleksi-group">
                    <label>Jenis Bahan</label>
                    <input type="text"
                           name="jenis_bahan"
                           value="<?= e($item['jenis_bahan'] ?? '') ?>"
                           placeholder="Contoh: Buku / Koin Logam">
                </div>

                <div class="form-koleksi-group">
                    <label>Pengarang</label>
                    <input type="text"
                           name="pengarang"
                           value="<?= e($item['pengarang'] ?? '') ?>"
                           placeholder="Nama pengarang (jika literatur)">
                </div>

                <div class="form-koleksi-group">
                    <label>Penerbit</label>
                    <input type="text"
                           name="penerbit"
                           value="<?= e($item['penerbit'] ?? '') ?>"
                           placeholder="Nama penerbit / kerajaan emisi">
                </div>

                <div class="form-koleksi-group">
                    <label>Tahun Terbit</label>
                    <input type="number"
                           name="tahun_terbit"
                           min="1901"
                           max="2155"
                           value="<?= e($item['tahun_terbit'] ?? '') ?>"
                           placeholder="Contoh: 2020">
                </div>

                <div class="form-koleksi-group">
                    <label>Bahasa</label>
                    <input type="text"
                           name="bahasa"
                           value="<?= e($item['bahasa'] ?? '') ?>"
                           placeholder="Contoh: Indonesia">
                </div>

                <div class="form-koleksi-group">
                    <label>Nominal Mata Uang</label>
                    <input type="text"
                           name="nominal"
                           value="<?= e($item['nominal'] ?? '') ?>"
                           placeholder="Diisi jika koleksi berupa mata uang">
                </div>

                <div class="form-koleksi-group">
                    <label>Bahan Material</label>
                    <input type="text"
                           name="bahan_material"
                           value="<?= e($item['bahan_material'] ?? '') ?>"
                           placeholder="Contoh: Perak, tembaga">
                </div>

                <div class="form-koleksi-group full-width">
                    <label>Subjek / Kata Kunci</label>
                    <textarea name="subjek_kata_kunci"
                              rows="3"
                              placeholder="Masukkan subjek atau kata kunci koleksi"><?= e($item['subjek_kata_kunci'] ?? '') ?></textarea>
                </div>

                <div class="form-koleksi-group full-width">
                    <label>Abstrak</label>
                    <textarea name="abstrak"
                              rows="5"
                              placeholder="Masukkan ringkasan atau deskripsi koleksi"><?= e($item['abstrak'] ?? '') ?></textarea>
                </div>

            </div>
        </div>

        <div class="form-koleksi-actions">
            <button type="submit" class="btn-simpan-koleksi">
                Simpan Perubahan
            </button>

            <a href="kelola-koleksi.php" class="btn-kembali-koleksi">
                Kembali
            </a>
        </div>

    </form>
</main>

<?php include 'layout/footer.php'; ?>

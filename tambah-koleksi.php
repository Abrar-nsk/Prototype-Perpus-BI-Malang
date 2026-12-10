<?php
require_once 'lib/fungsi.php';

wajib_admin();

$judul_halaman = 'Tambah Koleksi | Perpustakaan BI Malang';

include 'layout/header.php';
?>

<main class="container form-koleksi-page">

    <div class="form-koleksi-header">
        <h1>Tambah Koleksi</h1>
        <p>Masukkan informasi koleksi baru ke dalam database.</p>
    </div>

    <?php tampil_flash(); ?>

    <form class="form-koleksi" action="proses-tambah-koleksi.php"
          method="POST" enctype="multipart/form-data">

        <input type="hidden" name="csrf"
               value="<?= e(csrf_token()) ?>">

        <div class="form-koleksi-section">
            <h2>Informasi Utama Koleksi</h2>

            <div class="form-koleksi-grid">

                <div class="form-koleksi-group">
                    <label>Nomor Inventaris</label>
                    <input type="text" name="nomor_inventaris"
                           placeholder="Contoh: LIT-004" required>
                </div>

                <div class="form-koleksi-group">
                    <label>Judul Koleksi</label>
                    <input type="text" name="judul_koleksi"
                           placeholder="Masukkan judul koleksi" required>
                </div>

                <div class="form-koleksi-group">
                    <label>Kategori Koleksi</label>
                    <select name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Literatur">Literatur</option>
                        <option value="Mata Uang Bersejarah">
                            Mata Uang Bersejarah
                        </option>
                    </select>
                </div>

                <div class="form-koleksi-group">
                    <label>Tahun Perolehan</label>
                    <input type="number" name="tahun_perolehan"
                           min="1901" max="2155"
                           placeholder="Contoh: 2021">
                </div>

            </div>
        </div>

        <div class="form-koleksi-section">
            <h2>File dan Dokumentasi</h2>

            <div class="form-koleksi-grid">

                <div class="form-koleksi-group">
                    <label>Gambar Koleksi</label>
                    <input type="file" name="gambar_file"
                           accept=".jpg,.jpeg,.png,.webp">
                    <small>Format JPG, PNG, atau WEBP. Maksimal 5 MB.</small>
                </div>

                <div class="form-koleksi-group">
                    <label>File PDF</label>
                    <input type="file" name="pdf_file"
                           accept=".pdf">
                    <small>Format PDF. Maksimal 20 MB.</small>
                </div>

            </div>
        </div>

        <div class="form-koleksi-section">
            <h2>Metadata Koleksi</h2>

            <div class="form-koleksi-grid">

                <div class="form-koleksi-group">
                    <label>Jenis Bahan</label>
                    <input type="text" name="jenis_bahan"
                           placeholder="Contoh: Buku">
                </div>

                <div class="form-koleksi-group">
                    <label>Pengarang</label>
                    <input type="text" name="pengarang"
                           placeholder="Nama pengarang">
                </div>

                <div class="form-koleksi-group">
                    <label>Penerbit</label>
                    <input type="text" name="penerbit"
                           placeholder="Nama penerbit">
                </div>

                <div class="form-koleksi-group">
                    <label>Tahun Terbit</label>
                    <input type="number" name="tahun_terbit"
                           min="1901" max="2155"
                           placeholder="Contoh: 2020">
                </div>

                <div class="form-koleksi-group">
                    <label>Bahasa</label>
                    <input type="text" name="bahasa"
                           placeholder="Contoh: Indonesia">
                </div>

                <div class="form-koleksi-group">
                    <label>Nominal Mata Uang</label>
                    <input type="text" name="nominal"
                           placeholder="Diisi jika koleksi berupa mata uang">
                </div>

                <div class="form-koleksi-group">
                    <label>Bahan Material</label>
                    <input type="text" name="bahan_material"
                           placeholder="Contoh: Perak, tembaga">
                </div>

                <div class="form-koleksi-group full-width">
                    <label>Subjek / Kata Kunci</label>
                    <textarea name="subjek_kata_kunci"
                              rows="3"
                              placeholder="Masukkan subjek atau kata kunci koleksi"></textarea>
                </div>

                <div class="form-koleksi-group full-width">
                    <label>Abstrak</label>
                    <textarea name="abstrak"
                              rows="5"
                              placeholder="Masukkan ringkasan atau deskripsi koleksi"></textarea>
                </div>

            </div>
        </div>

        <div class="form-koleksi-actions">
            <button type="submit" class="btn-simpan-koleksi">
                Simpan Koleksi
            </button>

            <a href="kelola-koleksi.php" class="btn-kembali-koleksi">
                Kembali
            </a>
        </div>

    </form>
</main>

<?php include 'layout/footer.php'; ?>

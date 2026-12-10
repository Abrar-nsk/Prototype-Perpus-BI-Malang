<?php
require_once 'lib/fungsi.php';

if (sudah_login()) {
    arahkan('index.php');
}

// Isian sebelumnya (jika validasi server gagal), lalu langsung dihapus dari sesi
$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);

function lama($old, $kunci)
{
    return e($old[$kunci] ?? '');
}

$judul_halaman = 'Pendaftaran - Perpustakaan BI Malang';
include 'layout/header.php';
?>

    <main class="container">
        <h2>Formulir Pendaftaran Anggota Baru</h2>

        <?php tampil_flash(); ?>

        <form action="proses_daftar.php" method="POST">
            <!-- 1. Text Box dengan Completeness Check (required) -->
            <div class="form-group">
                <label for="nama">Nama Lengkap (Sesuai KTP/KTM):</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    required
                    maxlength="100"
                    placeholder="Masukkan nama lengkap"
                    pattern="[A-Z ]+"
                    title="Nama hanya boleh berisi huruf kapital A-Z dan spasi."
                    oninput="this.value = this.value.toUpperCase();"
                    value="<?= lama($old, 'nama') ?>"
                >
            </div>

            <!-- 2. Text Box dengan Format Check (type="email") -->
            <div class="form-group">
                <label for="email">Alamat Email Aktif:</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    placeholder="contoh@domain.com"
                    value="<?= lama($old, 'email') ?>"
                >
            </div>

            <!-- 3. Password -->
            <div class="form-group">
                <label for="password">Password (Minimal 6 Karakter):</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    minlength="6"
                    placeholder="Masukkan password akun Anda"
                >
            </div>

            <!-- 4. Konfirmasi Password -->
            <div class="form-group">
                <label for="konfirmasi_password">Konfirmasi Password:</label>
                <input
                    type="password"
                    id="konfirmasi_password"
                    name="konfirmasi_password"
                    required
                    minlength="6"
                    placeholder="Ulangi password di atas"
                >
            </div>

            <!-- 5. Drop-down Selection List -->
            <div class="form-group">
                <label for="kategori">Kategori Anggota:</label>
                <select id="kategori" name="kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php
                    $opsi_kategori = [
                        'mahasiswa' => 'Mahasiswa / Pelajar',
                        'peneliti'  => 'Peneliti / Dosen',
                        'umum'      => 'Masyarakat Umum',
                    ];
                    foreach ($opsi_kategori as $nilai => $label):
                    ?>
                        <option value="<?= e($nilai) ?>"<?= (($old['kategori'] ?? '') === $nilai) ? ' selected' : '' ?>>
                            <?= e($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- 4. Radio Button Selection List (Mutually Exclusive) -->
            <div class="form-group">
                <label>Jenis Kelamin:</label>
                <input type="radio" id="jk_l" name="jk" value="L" required<?= (($old['jk'] ?? '') === 'L') ? ' checked' : '' ?>>
                <label for="jk_l" style="display:inline;">Laki-laki</label>
                <input type="radio" id="jk_p" name="jk" value="P"<?= (($old['jk'] ?? '') === 'P') ? ' checked' : '' ?>>
                <label for="jk_p" style="display:inline;">Perempuan</label>
            </div>

            <!-- 5. Check Box Selection List (Multiple Choice) -->
            <div class="form-group">
                <label>Minat Koleksi Digital (Boleh Pilih Lebih dari Satu):</label>
                <?php $minat_lama = $old['minat'] ?? []; ?>
                <input type="checkbox" id="c1" name="minat[]" value="literatur"<?= in_array('literatur', $minat_lama, true) ? ' checked' : '' ?>>
                <label for="c1" style="display:inline;">Katalog Literatur Ekonomi</label><br>
                <input type="checkbox" id="c2" name="minat[]" value="mata_uang"<?= in_array('mata_uang', $minat_lama, true) ? ' checked' : '' ?>>
                <label for="c2" style="display:inline;">Mata Uang Bersejarah</label><br>
            </div>

            <!-- Tombol Aksi -->
            <button type="submit" class="btn-submit">Daftarkan Anggota Baru</button>
        </form>

        <p class="catatan-form">Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </main>

<?php include 'layout/footer.php'; ?>

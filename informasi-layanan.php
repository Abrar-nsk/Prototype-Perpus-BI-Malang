<?php
require_once 'lib/fungsi.php';

$judul_halaman = 'Informasi Layanan | Perpustakaan BI Malang';

// Jenis layanan yang ditampilkan sebagai kartu
$layanan = [
    [
        'judul' => 'Layanan Referensi',
        'isi'   => 'Bantuan pustakawan dalam menelusuri literatur ekonomi, moneter, dan keuangan untuk keperluan belajar maupun penelitian.'
    ],
    [
        'judul' => 'Ruang Baca',
        'isi'   => 'Membaca koleksi cetak seperti monograf, laporan, dan terbitan Bank Indonesia langsung di perpustakaan.'
    ],
    [
        'judul' => 'Katalog Literatur Digital',
        'isi'   => 'Penelusuran metadata koleksi secara daring melalui situs ini: judul, pengarang, penerbit, tahun, dan subjek.'
    ],
    [
        'judul' => 'Pameran Virtual Mata Uang',
        'isi'   => 'Penyajian visual koleksi mata uang bersejarah untuk meningkatkan literasi sejarah ekonomi dan moneter.'
    ],
    [
        'judul' => 'Favorit Anggota',
        'isi'   => 'Simpan koleksi pilihan ke daftar favorit pribadi. Fitur ini hanya tersedia bagi anggota yang sudah login.'
    ],
    [
        'judul' => 'Kunjungan Edukasi',
        'isi'   => 'Kunjungan kelompok sekolah atau kampus untuk mengenal perpustakaan dan koleksinya. Hubungi perpustakaan untuk penjadwalan.'
    ],
];

// Kategori keanggotaan
$keanggotaan = [
    ['kategori' => 'Mahasiswa / Pelajar', 'akses' => 'Katalog literatur, pameran virtual, dan favorit'],
    ['kategori' => 'Peneliti / Dosen',    'akses' => 'Katalog literatur, pameran virtual, favorit, dan bantuan referensi'],
    ['kategori' => 'Masyarakat Umum',     'akses' => 'Katalog literatur, pameran virtual, dan favorit'],
];

$tata_tertib = [
    'Anggota wajib mendaftar dengan nama lengkap sesuai KTP/KTM dan email aktif.',
    'Gunakan email terdaftar dan password akun Anda saat login; jangan membagikan akun kepada orang lain.',
    'Jaga ketenangan dan kebersihan selama berada di ruang perpustakaan.',
    'Koleksi dilarang dicoret, dilipat, atau dirusak dalam bentuk apa pun.',
    'Pemotretan atau penyalinan koleksi mengikuti ketentuan hak cipta dan izin petugas.',
];

include 'layout/header.php';
?>

    <!-- Konten Utama -->
    <main>
        <h2>Informasi Layanan</h2>
        <p class="intro">Perpustakaan Bank Indonesia Malang melayani kebutuhan informasi seputar ekonomi, moneter, dan sejarah mata uang bagi pelajar, mahasiswa, peneliti, dan masyarakat umum.</p>

        <?php tampil_flash(); ?>

        <!-- Jenis Layanan -->
        <section class="info-section">
            <h3>Jenis Layanan</h3>
            <div class="layanan-grid">
                <?php foreach ($layanan as $item): ?>
                    <article class="layanan-card">
                        <h4><?= e($item['judul']) ?></h4>
                        <p><?= e($item['isi']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Keanggotaan -->
        <section class="info-section">
            <h3>Keanggotaan</h3>
            <p>Pendaftaran anggota gratis dan terbuka untuk tiga kategori berikut.</p>
            <table class="metadata-table">
                <tr>
                    <th>Kategori</th>
                    <th>Layanan yang Dapat Digunakan</th>
                </tr>
                <?php foreach ($keanggotaan as $k): ?>
                    <tr>
                        <td><?= e($k['kategori']) ?></td>
                        <td><?= e($k['akses']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <div class="info-cta">
                <?php if (sudah_login()): ?>
                    <p>Anda sudah login sebagai anggota. Lihat koleksi yang Anda simpan di halaman Favorit.</p>
                    <a href="favorit.php" class="detail-link">Buka Favorit Saya</a>
                <?php else: ?>
                    <p>Belum menjadi anggota? Daftar atau login untuk menggunakan fitur favorit.</p>
                    <a href="daftar.php" class="detail-link">Daftar Anggota</a>
                    <a href="login.php" class="detail-link">Login</a>
                <?php endif; ?>
            </div>
        </section>

        <!-- Jam Layanan & Kontak -->
        <section class="info-section">
            <h3>Jam Layanan &amp; Kontak</h3>
            <table class="metadata-table">
                <tr>
                    <th>Lokasi</th>
                    <td>Kantor Perwakilan Bank Indonesia Malang, Jl. Merdeka Utara No. 7, Malang</td>
                </tr>
                <tr>
                    <th>Hari Layanan</th>
                    <td>Senin – Jumat (hari kerja). Jam operasional dapat berubah, silakan cek pengumuman resmi sebelum berkunjung.</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>pusriset@bi.go.id</td>
                </tr>
                <tr>
                    <th>Instagram</th>
                    <td>@bank_indonesia_malang</td>
                </tr>
            </table>
        </section>

        <!-- Tata Tertib -->
        <section class="info-section">
            <h3>Tata Tertib Singkat</h3>
            <ol class="tata-tertib">
                <?php foreach ($tata_tertib as $aturan): ?>
                    <li><?= e($aturan) ?></li>
                <?php endforeach; ?>
            </ol>
        </section>
    </main>

<?php include 'layout/footer.php'; ?>

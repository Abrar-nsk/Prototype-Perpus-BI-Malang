<?php
require_once 'lib/fungsi.php';

// Halaman hanya dapat diakses oleh admin
wajib_admin();

// Ambil seluruh data koleksi beserta nama kategori menggunakan MySQLi
$sql = "SELECT
            k.*,
            kk.nama_kategori AS kategori
        FROM koleksi AS k
        INNER JOIN kategori_koleksi AS kk
            ON k.id_kategori = kk.id_kategori
        ORDER BY k.id_koleksi DESC";

$result = mysqli_query($db, $sql);

if (!$result) {
    die('Gagal mengambil data koleksi: ' . mysqli_error($db));
}

$total_koleksi = mysqli_num_rows($result);

$judul_halaman = 'Kelola Koleksi | Perpustakaan BI Malang';

include 'layout/header.php';
?>

<main class="container">
    <h1>Kelola Koleksi</h1>
    <p>Halaman pengelolaan koleksi literatur dan mata uang bersejarah.</p>

    <?php tampil_flash(); ?>

    <div style="margin: 20px 0;">
        <a href="tambah-koleksi.php" class="action-btn">
            + Tambah Koleksi
        </a>
    </div>

    <p>Total koleksi: <?= $total_koleksi ?></p>

    <div class="table-responsive" style="overflow-x: auto; margin-top: 20px;">
        <table class="tabel-kelola">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nomor Inventaris</th>
                    <th>Judul Koleksi</th>
                    <th>Kategori</th>
                    <th>Tahun Perolehan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($total_koleksi > 0): ?>
                    <?php
                    $i = 1;

                    // Ambil data menggunakan MySQLi
                    while ($item = mysqli_fetch_assoc($result)):
                    ?>
                        <tr>
                            <td><?= $i++ ?></td>

                            <td>
                                <?= e($item['nomor_inventaris']) ?>
                            </td>

                            <td>
                                <?= e($item['judul_koleksi']) ?>
                            </td>

                            <td>
                                <?= e($item['kategori']) ?>
                            </td>

                            <td>
                                <?= e($item['tahun_perolehan'] ?? '-') ?>
                            </td>

                            <td>
                                <a href="edit-koleksi.php?id=<?= (int) $item['id_koleksi'] ?>">
                                    Edit
                                </a>

                                <form action="proses-hapus-koleksi.php"
                                      method="POST"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus koleksi ini?');">

                                    <input type="hidden"
                                           name="csrf"
                                           value="<?= e(csrf_token()) ?>">

                                    <input type="hidden"
                                           name="id_koleksi"
                                           value="<?= (int) $item['id_koleksi'] ?>">

                                    <button type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="6">Belum ada data koleksi.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php
mysqli_free_result($result);
include 'layout/footer.php';
?>

<?php
require_once 'lib/fungsi.php';

// Anggota yang sudah login tidak perlu melihat formulir login lagi
if (sudah_login()) {
    arahkan('index.php');
}

$judul_halaman = 'Login - Perpustakaan BI Malang';
include 'layout/header.php';
?>

    <!-- KONTEN LOGIN -->
    <main class="login-container">
        <div class="login-card">
            <h2>Login Akun</h2>
            <p class="login-description">
                Silakan masukkan alamat email dan password akun Anda.
            </p>

            <?php tampil_flash(); ?>

            <form action="proses_login.php" method="POST">
                <!-- Email -->
                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="contoh@email.com"
                        required
                        autocomplete="email"
                    >
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password Anda"
                        required
                        autocomplete="current-password"
                    >
                </div>

                <!-- Tombol Login -->
                <button type="submit" class="btn-login">Masuk</button>
            </form>

            <!-- Link Pendaftaran -->
            <div class="register-link">
                <p>Belum memiliki akun?</p>
                <a href="daftar.php">Daftar sebagai anggota baru</a>
            </div>
        </div>
    </main>

<?php include 'layout/footer.php'; ?>

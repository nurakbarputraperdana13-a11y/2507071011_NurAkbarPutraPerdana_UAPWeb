<?php
/**
 * auth.php
 * Halaman registrasi dan login asisten laboratorium.
 * Password disimpan memakai password_hash() dan diverifikasi
 * memakai password_verify(). Seluruh query memakai prepared statement.
 */
session_start();

require_once 'koneksi.php';

// Bila sudah login, langsung masuk dashboard.
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$mode = (isset($_GET['mode']) && $_GET['mode'] === 'register') ? 'register' : 'login';
$error = [];
$pesan = '';

if (isset($_SESSION['pesan'])) {
    $pesan = $_SESSION['pesan'];
    unset($_SESSION['pesan']);
}

$nilai_nama = '';
$nilai_email = '';

// ---------------------------------------------------------------------
// Proses registrasi akun baru
// ---------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'register') {
    $mode = 'register';

    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $konfirmasi = (string) ($_POST['konfirmasi'] ?? '');

    $nilai_nama = $nama;
    $nilai_email = $email;

    // Validasi input tidak kosong dan panjang password minimal 6 karakter.
    if ($nama === '') {
        $error[] = 'Nama wajib diisi.';
    }

    if ($email === '') {
        $error[] = 'Email wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error[] = 'Format email tidak valid.';
    }

    if ($password === '') {
        $error[] = 'Password wajib diisi.';
    } elseif (strlen($password) < 6) {
        $error[] = 'Password minimal 6 karakter.';
    }

    if ($konfirmasi !== $password) {
        $error[] = 'Konfirmasi password tidak sama dengan password.';
    }

    // Pastikan nama belum dipakai (nama bersifat UNIQUE).
    if (!$error) {
        $cek = mysqli_prepare($koneksi, 'SELECT id FROM users WHERE nama = ?');
        mysqli_stmt_bind_param($cek, 's', $nama);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {
            $error[] = 'Nama pengguna sudah terdaftar.';
        }

        mysqli_stmt_close($cek);
    }

    if (!$error) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $simpan = mysqli_prepare($koneksi, 'INSERT INTO users (nama, email, password) VALUES (?, ?, ?)');
        mysqli_stmt_bind_param($simpan, 'sss', $nama, $email, $hash);

        if (mysqli_stmt_execute($simpan)) {
            mysqli_stmt_close($simpan);

            $_SESSION['pesan'] = 'Registrasi berhasil. Silakan login memakai akun baru Anda.';
            header('Location: auth.php');
            exit;
        }

        $error[] = 'Registrasi gagal disimpan ke database.';
        mysqli_stmt_close($simpan);
    }
}

// ---------------------------------------------------------------------
// Proses login
// ---------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'login') {
    $nama = trim($_POST['nama'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    $nilai_nama = $nama;

    if ($nama === '') {
        $error[] = 'Nama wajib diisi.';
    }

    if ($password === '') {
        $error[] = 'Password wajib diisi.';
    }

    if (!$error) {
        $cari = mysqli_prepare($koneksi, 'SELECT id, nama, email, password FROM users WHERE nama = ?');
        mysqli_stmt_bind_param($cari, 's', $nama);
        mysqli_stmt_execute($cari);

        $hasil = mysqli_stmt_get_result($cari);
        $user = $hasil ? mysqli_fetch_assoc($hasil) : null;

        mysqli_stmt_close($cari);

        if ($user && password_verify($password, $user['password'])) {
            // Simpan data user ke session.
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['email'] = $user['email'];

            header('Location: dashboard.php');
            exit;
        }

        $error[] = 'Nama atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login &amp; Registrasi &mdash; <?= NAMA_APLIKASI ?></title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>

<body>
    <header class="site-header">
        <div class="header-inner">
            <img src="assets/logo-lab.svg" alt="Logo Laboratorium Komputer Ilmu Komputer" width="56" height="56" class="logo">
            <div class="brand">
                <h1><?= NAMA_APLIKASI ?></h1>
                <p><?= NAMA_LAB ?></p>
            </div>
        </div>
        <nav class="site-nav">
            <ul>
                <li><a href="auth.php" class="aktif">Login</a></li>
                <li><a href="auth.php?mode=register">Registrasi</a></li>
                <li><a href="https://www.unila.ac.id" target="_blank" rel="noopener">Website Unila</a></li>
            </ul>
        </nav>
    </header>

    <main class="halaman-auth">
        <section class="seksi">
            <h2>Akses Asisten Laboratorium</h2>
            <p class="keterangan">Masuk untuk mengelola data peminjaman inventaris laboratorium.
                Belum punya akun? Silakan registrasi terlebih dahulu.</p>

            <?php if ($pesan !== '') : ?>
                <div class="pesan pesan-sukses"><?= bersih($pesan) ?></div>
            <?php endif; ?>

            <?php if ($error) : ?>
                <div class="pesan pesan-error">
                    <ul>
                        <?php foreach ($error as $baris_error) : ?>
                            <li><?= bersih($baris_error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="grid-auth">
                <?php if ($mode === 'login') : ?>
                    <article class="card">
                        <h3>Form Login</h3>
                        <form action="auth.php" method="POST" class="form-auth">
                            <input type="hidden" name="aksi" value="login">
                            <fieldset>
                                <legend>Data Akun</legend>

                                <div class="grup-input">
                                    <label for="login-nama">Nama</label>
                                    <input type="text" id="login-nama" name="nama" value="<?= bersih($nilai_nama) ?>" placeholder="Nama asisten" required>
                                </div>

                                <div class="grup-input">
                                    <label for="login-password">Password</label>
                                    <input type="password" id="login-password" name="password" placeholder="Minimal 6 karakter" minlength="6" required>
                                </div>
                            </fieldset>

                            <button type="submit" class="btn btn-utama">Masuk</button>
                            <p class="tautan-bawah">Belum punya akun?
                                <a href="auth.php?mode=register">Registrasi di sini</a>
                            </p>
                        </form>
                    </article>
                <?php else : ?>
                    <article class="card">
                        <h3>Form Registrasi</h3>
                        <form action="auth.php?mode=register" method="POST" class="form-auth">
                            <input type="hidden" name="aksi" value="register">
                            <fieldset>
                                <legend>Data Akun Baru</legend>

                                <div class="grup-input">
                                    <label for="daftar-nama">Nama</label>
                                    <input type="text" id="daftar-nama" name="nama" maxlength="50" value="<?= bersih($nilai_nama) ?>" placeholder="Nama asisten" required>
                                </div>

                                <div class="grup-input">
                                    <label for="daftar-email">Email</label>
                                    <input type="email" id="daftar-email" name="email" value="<?= bersih($nilai_email) ?>" placeholder="nama@email.com" required>
                                </div>

                                <div class="grup-input">
                                    <label for="daftar-password">Password</label>
                                    <input type="password" id="daftar-password" name="password" minlength="6" placeholder="Minimal 6 karakter" required>
                                </div>

                                <div class="grup-input">
                                    <label for="daftar-konfirmasi">Konfirmasi Password</label>
                                    <input type="password" id="daftar-konfirmasi" name="konfirmasi" minlength="6" placeholder="Ulangi password" required>
                                </div>
                            </fieldset>

                            <button type="submit" class="btn btn-utama">Registrasi</button>
                            <p class="tautan-bawah">Sudah punya akun?
                                <a href="auth.php">Login di sini</a>
                            </p>
                        </form>
                    </article>
                <?php endif; ?>

                <aside class="panel-aside">
                    <h3>Informasi</h3>
                    <ul class="daftar-kategori">
                        <li>Wajib memakai akun asisten laboratorium.</li>
                        <li>Password disimpan dalam bentuk hash.</li>
                        <li>Setiap halaman data diproteksi session.</li>
                        <li>Logout setelah selesai memakai komputer lab.</li>
                    </ul>
                    <p class="keterangan">Kategori perangkat yang dikelola:
                        <?= jumlah_kategori() ?> kategori.</p>
                </aside>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <p>&copy; <?= date('Y') ?> <?= NAMA_APLIKASI ?> &mdash; <?= NAMA_LAB ?> | Versi <?= VERSI_APLIKASI ?></p>
    </footer>
</body>

</html>

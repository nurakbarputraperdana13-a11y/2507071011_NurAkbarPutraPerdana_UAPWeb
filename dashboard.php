<?php
/**
 * dashboard.php
 * Halaman utama SIM-LAB. Menampilkan ringkasan data, tabel jadwal piket
 * asisten (rowspan & colspan), tata tertib, dan daftar kategori.
 */
session_start();

// Proteksi halaman: wajib login.
if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}

require_once 'koneksi.php';

// ---------------------------------------------------------------------
// Statistik ringkas untuk kartu dashboard
// ---------------------------------------------------------------------
$total_peminjaman = 0;
$total_unit = 0;
$perlu_kalibrasi = 0;

$ringkasan = mysqli_query($koneksi, 'SELECT COUNT(*) AS jml, COALESCE(SUM(jumlah), 0) AS unit FROM peminjaman');
if ($ringkasan) {
    $baris = mysqli_fetch_assoc($ringkasan);
    $total_peminjaman = (int) $baris['jml'];
    $total_unit = (int) $baris['unit'];
}

$kalibrasi = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM peminjaman WHERE kondisi = 'Perlu Kalibrasi'");
if ($kalibrasi) {
    $baris = mysqli_fetch_assoc($kalibrasi);
    $perlu_kalibrasi = (int) $baris['jml'];
}

$pesan = '';
if (isset($_SESSION['pesan'])) {
    $pesan = $_SESSION['pesan'];
    unset($_SESSION['pesan']);
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard &mdash; <?= NAMA_APLIKASI ?></title>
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
                <li><a href="dashboard.php" class="aktif">Dashboard</a></li>
                <li><a href="index.php">Data Peminjaman</a></li>
                <li><a href="tambah.php">Tambah Data</a></li>
                <li><a href="#tata-tertib">Tata Tertib</a></li>
                <li><a href="https://www.unila.ac.id" target="_blank" rel="noopener">Website Unila</a></li>
                <li><a href="logout.php" class="tautan-keluar">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="seksi">
            <h2>Selamat Datang, <?= bersih($_SESSION['nama']) ?></h2>
            <p class="keterangan">Anda masuk sebagai asisten laboratorium. Gunakan menu di atas untuk
                mengelola data peminjaman inventaris lab.</p>

            <?php if ($pesan !== '') : ?>
                <div class="pesan pesan-sukses"><?= bersih($pesan) ?></div>
            <?php endif; ?>

            <div class="stat-grid">
                <article class="card kartu-statistik">
                    <span class="badge">Total</span>
                    <h3><?= $total_peminjaman ?></h3>
                    <p>Transaksi peminjaman</p>
                </article>

                <article class="card kartu-statistik">
                    <span class="badge badge-teal">Unit</span>
                    <h3><?= $total_unit ?></h3>
                    <p>Total unit alat dipinjam</p>
                </article>

                <article class="card kartu-statistik">
                    <span class="badge badge-warning">Cek</span>
                    <h3><?= $perlu_kalibrasi ?></h3>
                    <p>Alat perlu kalibrasi</p>
                </article>

                <article class="card kartu-statistik">
                    <span class="badge badge-netral">Data</span>
                    <h3><?= jumlah_kategori() ?></h3>
                    <p>Kategori perangkat</p>
                </article>
            </div>
        </section>

        <section class="seksi">
            <h2>Jadwal Piket Asisten Laboratorium</h2>
            <p class="keterangan">Jadwal di bawah memakai penggabungan sel vertical (rowspan)
                dan horizontal (colspan).</p>

            <div class="tabel-responsif">
                <table class="tabel-data tabel-jadwal">
                    <caption>Jadwal piket mingguan asisten laboratorium</caption>
                    <thead>
                        <tr>
                            <th rowspan="2" scope="col">Hari</th>
                            <th colspan="2" scope="colgroup">Sesi Pagi</th>
                            <th rowspan="2" scope="col">Sesi Siang</th>
                            <th rowspan="2" scope="col">Penanggung Jawab</th>
                        </tr>
                        <tr>
                            <th scope="col">Jam Mulai</th>
                            <th scope="col">Jam Selesai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th rowspan="3" scope="rowgroup">Senin &ndash; Rabu</th>
                            <td>08:00 WIB</td>
                            <td>11:30 WIB</td>
                            <td>13:00 &ndash; 16:00 WIB</td>
                            <td>Asisten Matkul Jaringan</td>
                        </tr>
                        <tr>
                            <td>08:00 WIB</td>
                            <td>11:30 WIB</td>
                            <td>13:00 &ndash; 16:00 WIB</td>
                            <td>Asisten Matkul Pemrograman</td>
                        </tr>
                        <tr>
                            <td>08:00 WIB</td>
                            <td>11:30 WIB</td>
                            <td>13:00 &ndash; 16:00 WIB</td>
                            <td>Asisten Matkul Multimedia</td>
                        </tr>
                        <tr>
                            <th scope="row">Kamis</th>
                            <td>08:00 WIB</td>
                            <td>11:00 WIB</td>
                            <td>13:30 &ndash; 16:00 WIB</td>
                            <td>Asisten Matkul Pemrograman</td>
                        </tr>
                        <tr>
                            <th scope="row">Jumat</th>
                            <td>08:00 WIB</td>
                            <td>11:00 WIB</td>
                            <td>13:30 &ndash; 16:00 WIB</td>
                            <td>Asisten Matkul Pemrograman</td>
                        </tr>
                        <tr class="baris-catatan">
                            <td colspan="5">Catatan: peminjaman di luar jam operasional wajib mendapat izin Kepala Laboratorium.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="seksi seksi-tata-tertib" id="tata-tertib">
            <h2>Tata Tertib Peminjaman</h2>
            <p class="keterangan">Patuhi seluruh ketentuan berikut agar peminjaman alat laboratorium
                tercatat rapi dan aman.</p>

            <div class="kotak-info">
                <h3>Wajib Dibaca</h3>
                <p>Setiap alat yang dipinjam harus dicatat pada sistem sebelum dibawa keluar laboratorium.</p>
            </div>

            <div class="kotak-catatan">
                <h3>Sanksi</h3>
                <p>Keterlambatan pengembalian lebih dari satu hari membuat akun peminjam dibekukan sementara.</p>
            </div>

            <p class="pembersih"></p>

            <ol class="daftar-berurut">
                <li>Mengisi form peminjaman lengkap pada menu Tambah Data.</li>
                <li>Menunjukkan kartu identitas mahasiswa kepada asisten piket.</li>
                <li>Memeriksa kondisi alat bersama asisten sebelum alat dibawa.</li>
                <li>Mengembalikan alat paling lambat pukul 16:00 WIB pada hari yang sama.</li>
                <li>Melaporkan kerusakan alat kepada Kepala Laboratorium.</li>
            </ol>
        </section>

        <aside class="panel-aside">
            <h3>Kategori Perangkat</h3>
            <ul class="daftar-kategori">
                <?php foreach ($daftar_kategori as $kategori) : ?>
                    <li><?= bersih($kategori) ?></li>
                <?php endforeach; ?>
            </ul>
            <p class="keterangan">Total <?= jumlah_kategori() ?> kategori terdaftar pada
                <?= NAMA_LAB ?>.</p>
        </aside>
    </main>

    <footer class="site-footer">
        <p>&copy; <?= date('Y') ?> <?= NAMA_APLIKASI ?> &mdash; <?= NAMA_LAB ?> | Versi <?= VERSI_APLIKASI ?></p>
    </footer>
</body>

</html>

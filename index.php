<?php
/**
 * index.php
 * Menampilkan seluruh data peminjaman, fitur pencarian (GET), serta
 * filter kategori/kondisi sebagai fitur bonus.
 */
session_start();

// Proteksi halaman: wajib login.
if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}

require_once 'koneksi.php';

$cari = trim($_GET['cari'] ?? '');
$filter_kategori = trim($_GET['kategori'] ?? '');
$filter_kondisi = trim($_GET['kondisi'] ?? '');

// ---------------------------------------------------------------------
// Query dinamis: pencarian kata kunci + filter kategori/kondisi
// ---------------------------------------------------------------------
$sql = 'SELECT * FROM peminjaman WHERE 1 = 1';
$tipe = '';
$nilai = [];

if ($cari !== '') {
    $sql .= ' AND (kode_alat LIKE ? OR nama_alat LIKE ? OR perlengkapan LIKE ?)';
    $kata = '%' . $cari . '%';
    $tipe .= 'sss';
    $nilai[] = $kata;
    $nilai[] = $kata;
    $nilai[] = $kata;
}

if ($filter_kategori !== '') {
    $sql .= ' AND kategori = ?';
    $tipe .= 's';
    $nilai[] = $filter_kategori;
}

if ($filter_kondisi !== '') {
    $sql .= ' AND kondisi = ?';
    $tipe .= 's';
    $nilai[] = $filter_kondisi;
}

$sql .= ' ORDER BY tanggal_pinjam DESC, id DESC';

$stmt = mysqli_prepare($koneksi, $sql);

if ($tipe !== '') {
    mysqli_stmt_bind_param($stmt, $tipe, ...$nilai);
}

mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

$jumlah_baris = $hasil ? mysqli_num_rows($hasil) : 0;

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
    <title>Data Peminjaman &mdash; <?= NAMA_APLIKASI ?></title>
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
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="index.php" class="aktif">Data Peminjaman</a></li>
                <li><a href="tambah.php">Tambah Data</a></li>
                <li><a href="dashboard.php#tata-tertib">Tata Tertib</a></li>
                <li><a href="https://www.unila.ac.id" target="_blank" rel="noopener">Website Unila</a></li>
                <li><a href="logout.php" class="tautan-keluar">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="seksi">
            <h2>Data Peminjaman Inventaris</h2>

            <?php if ($pesan !== '') : ?>
                <div class="pesan pesan-sukses"><?= bersih($pesan) ?></div>
            <?php endif; ?>

            <form action="index.php" method="GET" class="form-cari">
                <fieldset>
                    <legend>Pencarian &amp; Filter Data</legend>

                    <div class="grid-cari">
                        <div class="grup-input">
                            <label for="cari">Kata Kunci</label>
                            <input type="search" id="cari" name="cari" value="<?= bersih($cari) ?>" placeholder="Kode alat, nama alat, atau perlengkapan">
                        </div>

                        <div class="grup-input">
                            <label for="kategori">Kategori</label>
                            <select id="kategori" name="kategori">
                                <option value="">Semua kategori</option>
                                <?php foreach ($daftar_kategori as $kategori) : ?>
                                    <option value="<?= bersih($kategori) ?>" <?= $filter_kategori === $kategori ? 'selected' : '' ?>>
                                        <?= bersih($kategori) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="grup-input">
                            <label for="kondisi">Kondisi</label>
                            <select id="kondisi" name="kondisi">
                                <option value="">Semua kondisi</option>
                                <?php foreach ($daftar_kondisi as $kondisi) : ?>
                                    <option value="<?= bersih($kondisi) ?>" <?= $filter_kondisi === $kondisi ? 'selected' : '' ?>>
                                        <?= bersih($kondisi) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="grup-tombol">
                            <button type="submit" class="btn btn-utama">Cari</button>
                            <a href="index.php" class="btn btn-sekunder">Reset</a>
                        </div>
                    </div>
                </fieldset>
            </form>

            <p class="keterangan">Menampilkan <?= $jumlah_baris ?> data peminjaman.
                Ditampilkan oleh: <?= bersih($_SESSION['nama']) ?>.</p>

            <div class="tabel-responsif">
                <table class="tabel-data">
                    <caption>Daftar peminjaman peralatan laboratorium</caption>
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Kode Alat</th>
                            <th scope="col">Nama Alat</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Jumlah</th>
                            <th scope="col">Kondisi</th>
                            <th scope="col">Perlengkapan</th>
                            <th scope="col">Tanggal Pinjam</th>
                            <th scope="col">Jam</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($jumlah_baris > 0) : ?>
                            <?php while ($row = mysqli_fetch_assoc($hasil)) : ?>
                                <tr>
                                    <td><?= nomor_urut() ?></td>
                                    <td><code><?= bersih($row['kode_alat']) ?></code></td>
                                    <td><?= bersih($row['nama_alat']) ?></td>
                                    <td><?= bersih($row['kategori']) ?></td>
                                    <td><?= (int) $row['jumlah'] ?> unit</td>
                                    <td>
                                        <span class="status <?= $row['kondisi'] === 'Baik' ? 'status-baik' : 'status-perhatian' ?>">
                                            <?= bersih($row['kondisi']) ?>
                                        </span>
                                    </td>
                                    <td><?= $row['perlengkapan'] !== '' ? bersih($row['perlengkapan']) : '-' ?></td>
                                    <td><?= date('d-m-Y', strtotime($row['tanggal_pinjam'])) ?></td>
                                    <td><?= substr($row['jam_pinjam'], 0, 5) ?> WIB</td>
                                    <td class="kolom-aksi">
                                        <a href="edit.php?id=<?= (int) $row['id'] ?>" class="btn btn-kecil btn-sekunder">Edit</a>
                                        <a href="hapus.php?id=<?= (int) $row['id'] ?>" class="btn btn-kecil btn-hapus" data-nama="<?= bersih($row['nama_alat']) ?>">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="10" class="baris-kosong">Data peminjaman tidak ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <p><a href="tambah.php" class="btn btn-utama">Tambah Peminjaman Baru</a></p>
        </section>
    </main>

    <footer class="site-footer">
        <p>&copy; <?= date('Y') ?> <?= NAMA_APLIKASI ?> &mdash; <?= NAMA_LAB ?> | Versi <?= VERSI_APLIKASI ?></p>
    </footer>
</body>

</html>
<?php
mysqli_stmt_close($stmt);
?>

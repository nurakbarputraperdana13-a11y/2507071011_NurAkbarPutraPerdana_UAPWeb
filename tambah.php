<?php
/**
 * tambah.php
 * Form tambah data peminjaman (Create). Data dikirim via POST lalu
 * disimpan memakai prepared statement.
 */
session_start();

// Proteksi halaman: wajib login.
if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}

require_once 'koneksi.php';

$error = [];

// Nilai awal form.
$form = [
    'kode_alat' => '',
    'nama_alat' => '',
    'kategori' => '',
    'jumlah' => '',
    'kondisi' => '',
    'perlengkapan' => [],
    'tanggal_pinjam' => '',
    'jam_pinjam' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['kode_alat'] = strtoupper(trim($_POST['kode_alat'] ?? ''));
    $form['nama_alat'] = trim($_POST['nama_alat'] ?? '');
    $form['kategori'] = trim($_POST['kategori'] ?? '');
    $form['jumlah'] = trim($_POST['jumlah'] ?? '');
    $form['kondisi'] = trim($_POST['kondisi'] ?? '');
    $form['perlengkapan'] = isset($_POST['perlengkapan']) && is_array($_POST['perlengkapan'])
        ? $_POST['perlengkapan'] : [];
    $form['tanggal_pinjam'] = trim($_POST['tanggal_pinjam'] ?? '');
    $form['jam_pinjam'] = trim($_POST['jam_pinjam'] ?? '');

    // Validasi input.
    if ($form['kode_alat'] === '') {
        $error[] = 'Kode alat wajib diisi.';
    }

    if ($form['nama_alat'] === '') {
        $error[] = 'Nama alat wajib diisi.';
    }

    if (!in_array($form['kategori'], $daftar_kategori, true)) {
        $error[] = 'Kategori perangkat wajib dipilih.';
    }

    if ($form['jumlah'] === '' || !ctype_digit($form['jumlah']) || (int) $form['jumlah'] < 1) {
        $error[] = 'Jumlah unit wajib berupa angka minimal 1.';
    }

    if (!in_array($form['kondisi'], $daftar_kondisi, true)) {
        $error[] = 'Kondisi alat wajib dipilih.';
    }

    $tanggal_valid = DateTime::createFromFormat('Y-m-d', $form['tanggal_pinjam']);
    if ($form['tanggal_pinjam'] === '' || !$tanggal_valid) {
        $error[] = 'Tanggal pinjam wajib diisi dengan format yang benar.';
    }

    $jam_valid = DateTime::createFromFormat('H:i', substr($form['jam_pinjam'], 0, 5));
    if ($form['jam_pinjam'] === '' || !$jam_valid) {
        $error[] = 'Jam pinjam wajib diisi dengan format yang benar.';
    }

    // Simpan data ke database.
    if (!$error) {
        $jumlah = (int) $form['jumlah'];
        $perlengkapan = implode(', ', array_map('trim', $form['perlengkapan']));

        $simpan = mysqli_prepare(
            $koneksi,
            'INSERT INTO peminjaman
                (kode_alat, nama_alat, kategori, jumlah, kondisi, perlengkapan, tanggal_pinjam, jam_pinjam)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );

        mysqli_stmt_bind_param(
            $simpan,
            'sssissss',
            $form['kode_alat'],
            $form['nama_alat'],
            $form['kategori'],
            $jumlah,
            $form['kondisi'],
            $perlengkapan,
            $form['tanggal_pinjam'],
            $form['jam_pinjam']
        );

        if (mysqli_stmt_execute($simpan)) {
            mysqli_stmt_close($simpan);

            $_SESSION['pesan'] = 'Data peminjaman "' . $form['nama_alat'] . '" berhasil ditambahkan.';
            header('Location: index.php');
            exit;
        }

        $error[] = 'Data gagal disimpan ke database.';
        mysqli_stmt_close($simpan);
    }
}

$saran_kode = ['LAB-PRJ-01', 'LAB-RTR-02', 'LAB-KBL-03', 'LAB-MTM-04', 'LAB-AUD-05', 'LAB-PC-06'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data &mdash; <?= NAMA_APLIKASI ?></title>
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
                <li><a href="index.php">Data Peminjaman</a></li>
                <li><a href="tambah.php" class="aktif">Tambah Data</a></li>
                <li><a href="dashboard.php#tata-tertib">Tata Tertib</a></li>
                <li><a href="https://www.unila.ac.id" target="_blank" rel="noopener">Website Unila</a></li>
                <li><a href="logout.php" class="tautan-keluar">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="seksi">
            <h2>Tambah Peminjaman Baru</h2>
            <p class="keterangan">Lengkapi seluruh data alat yang dipinjam. Kolom bertanda wajib tidak boleh kosong.</p>

            <?php if ($error) : ?>
                <div class="pesan pesan-error">
                    <ul>
                        <?php foreach ($error as $baris_error) : ?>
                            <li><?= bersih($baris_error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="tambah.php" method="POST" class="form-data">
                <input type="hidden" name="petugas" value="<?= bersih($_SESSION['nama']) ?>">

                <fieldset>
                    <legend>Data Alat</legend>

                    <div class="grid-form">
                        <div class="grup-input">
                            <label for="kode_alat">Kode Alat</label>
                            <input type="text" id="kode_alat" name="kode_alat" list="saran-kode" maxlength="20" value="<?= bersih($form['kode_alat']) ?>" placeholder="LAB-PRJ-01" required>
                            <datalist id="saran-kode">
                                <?php foreach ($saran_kode as $kode) : ?>
                                    <option value="<?= bersih($kode) ?>"></option>
                                <?php endforeach; ?>
                            </datalist>
                        </div>

                        <div class="grup-input">
                            <label for="nama_alat">Nama Alat</label>
                            <input type="text" id="nama_alat" name="nama_alat" maxlength="100" value="<?= bersih($form['nama_alat']) ?>" placeholder="Proyektor Epson EB-X06" required>
                        </div>

                        <div class="grup-input">
                            <label for="kategori">Kategori Perangkat</label>
                            <select id="kategori" name="kategori" required>
                                <option value="">-- Pilih kategori --</option>
                                <?php foreach ($daftar_kategori as $kategori) : ?>
                                    <option value="<?= bersih($kategori) ?>" <?= $form['kategori'] === $kategori ? 'selected' : '' ?>>
                                        <?= bersih($kategori) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="grup-input">
                            <label for="jumlah">Jumlah Unit</label>
                            <input type="number" id="jumlah" name="jumlah" min="1" max="99" value="<?= bersih($form['jumlah']) ?>" placeholder="1" required>
                        </div>
                    </div>

                    <div class="grup-radio">
                        <p class="label-grup">Kondisi Alat</p>
                        <?php foreach ($daftar_kondisi as $indeks => $kondisi) : ?>
                            <label class="pilihan" for="kondisi-<?= $indeks ?>">
                                <input type="radio" id="kondisi-<?= $indeks ?>" name="kondisi" value="<?= bersih($kondisi) ?>" <?= $form['kondisi'] === $kondisi ? 'checked' : '' ?> required>
                                <?= bersih($kondisi) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <div class="grup-checkbox">
                        <p class="label-grup">Kelengkapan Tambahan</p>
                        <?php foreach ($daftar_perlengkapan as $indeks => $perlengkapan) : ?>
                            <label class="pilihan" for="lengkap-<?= $indeks ?>">
                                <input type="checkbox" id="lengkap-<?= $indeks ?>" name="perlengkapan[]" value="<?= bersih($perlengkapan) ?>" <?= in_array($perlengkapan, $form['perlengkapan'], true) ? 'checked' : '' ?>>
                                <?= bersih($perlengkapan) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Waktu Peminjaman</legend>

                    <div class="grid-form">
                        <div class="grup-input">
                            <label for="tanggal_pinjam">Tanggal Pinjam</label>
                            <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" value="<?= bersih($form['tanggal_pinjam']) ?>" required>
                        </div>

                        <div class="grup-input">
                            <label for="jam_pinjam">Jam Pinjam</label>
                            <input type="time" id="jam_pinjam" name="jam_pinjam" value="<?= bersih($form['jam_pinjam']) ?>" required>
                        </div>
                    </div>
                </fieldset>

                <div class="grup-tombol">
                    <button type="submit" class="btn btn-utama">Simpan Data</button>
                    <a href="index.php" class="btn btn-sekunder">Batal</a>
                </div>
            </form>
        </section>
    </main>

    <footer class="site-footer">
        <p>&copy; <?= date('Y') ?> <?= NAMA_APLIKASI ?> &mdash; <?= NAMA_LAB ?> | Versi <?= VERSI_APLIKASI ?></p>
    </footer>
</body>

</html>

<?php
/**
 * koneksi.php
 * Konfigurasi dasar SIM-LAB: konstanta, array data, fungsi kustom
 * (variable scope global dan static), serta koneksi ke MySQL.
 */

// ---------------------------------------------------------------------
// Konstanta aplikasi
// ---------------------------------------------------------------------
define('NAMA_LAB', 'Laboratorium Komputer Jurusan Ilmu Komputer Unila');
define('NAMA_APLIKASI', 'SIM-LAB');
define('VERSI_APLIKASI', '1.0.0');

// ---------------------------------------------------------------------
// Array data yang dipakai form dan dashboard
// ---------------------------------------------------------------------
$daftar_kategori = ['Proyektor', 'Jaringan', 'Alat Ukur', 'Audio', 'Komputer'];
$daftar_kondisi = ['Baik', 'Perlu Kalibrasi'];
$daftar_perlengkapan = ['Kabel Power', 'Tas/Case', 'Manual Book'];

/**
 * Fungsi dengan variable scope global.
 * Variabel $daftar_kategori diambil dari luar fungsi memakai global.
 *
 * @return int jumlah kategori perangkat
 */
function jumlah_kategori()
{
    global $daftar_kategori;

    return count($daftar_kategori);
}

/**
 * Fungsi dengan variable scope static.
 * Nilai $nomor tetap tersimpan di antara pemanggilan, sehingga
 * menghasilkan nomor urut otomatis pada tabel data.
 *
 * @return int nomor urut berikutnya
 */
function nomor_urut()
{
    static $nomor = 0;
    $nomor++;

    return $nomor;
}

/**
 * Mengamankan teks sebelum ditampilkan ke halaman HTML.
 *
 * @param string|null $teks teks mentah
 * @return string teks yang sudah di-escape
 */
function bersih($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// ---------------------------------------------------------------------
// Koneksi database MySQL
// ---------------------------------------------------------------------
$koneksi = mysqli_connect('localhost', 'root', '', 'db_uap_simlab');

if (!$koneksi) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

mysqli_set_charset($koneksi, 'utf8mb4');

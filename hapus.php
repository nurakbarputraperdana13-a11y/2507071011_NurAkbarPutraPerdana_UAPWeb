<?php
/**
 * hapus.php
 * Menghapus data peminjaman berdasarkan $_GET['id'] lalu mengarahkan
 * kembali ke index.php. Konfirmasi dilakukan di sisi klien (script.js).
 */
session_start();

// Proteksi halaman: wajib login.
if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}

require_once 'koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    $_SESSION['pesan'] = 'ID data peminjaman tidak valid.';
    header('Location: index.php');
    exit;
}

// Pastikan data memang ada sebelum dihapus.
$cek = mysqli_prepare($koneksi, 'SELECT nama_alat FROM peminjaman WHERE id = ?');
mysqli_stmt_bind_param($cek, 'i', $id);
mysqli_stmt_execute($cek);
$hasil = mysqli_stmt_get_result($cek);
$data = $hasil ? mysqli_fetch_assoc($hasil) : null;
mysqli_stmt_close($cek);

if (!$data) {
    $_SESSION['pesan'] = 'Data peminjaman tidak ditemukan.';
    header('Location: index.php');
    exit;
}

$hapus = mysqli_prepare($koneksi, 'DELETE FROM peminjaman WHERE id = ?');
mysqli_stmt_bind_param($hapus, 'i', $id);

if (mysqli_stmt_execute($hapus)) {
    $_SESSION['pesan'] = 'Data peminjaman "' . $data['nama_alat'] . '" berhasil dihapus.';
} else {
    $_SESSION['pesan'] = 'Data peminjaman gagal dihapus.';
}

mysqli_stmt_close($hapus);

header('Location: index.php');
exit;

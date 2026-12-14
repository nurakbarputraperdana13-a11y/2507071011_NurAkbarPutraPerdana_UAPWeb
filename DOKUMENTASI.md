# Dokumentasi UAP SIM-LAB

Dokumen ini menjadi kerangka laporan Word. Ganti setiap tulisan
`[Sisipkan screenshot ...]` dengan tangkapan layar halaman terkait,
lalu tempel seluruh isi dokumen ini ke file Word.

| Keterangan | Isi |
| :--- | :--- |
| Nama | Nur Akbar Putra Perdana |
| NPM | 2507071011 |
| Studi Kasus | A — SIM-LAB (NPM Ganjil) |
| Link GitHub | https://github.com/USERNAME/2507071011_NurAkbarPutraPerdana_UAPWeb |

---

## 1. Halaman Registrasi (`auth.php?mode=register`)

[Sisipkan screenshot halaman registrasi]

Penjelasan:
- Form memakai elemen semantik `header`, `nav`, `main`, `section`, `article`, `aside`, dan `footer`.
- Input dibungkus `fieldset` dan `legend`.
- Input `text` (nama), `email` (email), `password` (password dan konfirmasi).
- Validasi: seluruh input wajib terisi dan password minimal 6 karakter.
- Password disimpan memakai `password_hash()` dengan `PASSWORD_DEFAULT`.

## 2. Halaman Login (`auth.php`)

[Sisipkan screenshot halaman login]

Penjelasan:
- Login memakai nama dan password.
- Password diverifikasi memakai `password_verify()`.
- Query memakai prepared statement (`prepare`, `bind_param`, `execute`).
- Login berhasil menyimpan `user_id`, `nama`, dan `email` ke `$_SESSION`, lalu redirect ke `dashboard.php`.

## 3. Halaman Dashboard (`dashboard.php`)

[Sisipkan screenshot halaman dashboard]

Penjelasan:
- Header dan navigasi memakai `position: sticky` dengan `top: 0`.
- Empat kartu statistik memakai `position: relative` dengan badge `position: absolute`.
- Tabel jadwal piket memakai `rowspan` (kolom Hari) dan `colspan` (header Sesi Pagi serta baris catatan).
- Logo laboratorium ditampilkan dengan `<img src alt width height>`.
- Daftar berurutan (`<ol>`) untuk tata tertib, daftar tidak berurutan (`<ul>`) untuk kategori alat.
- Internal link `#tata-tertib` dan external link `https://www.unila.ac.id` dengan `target="_blank"`.
- Kotak info tata tertib memakai `float: left` dan `clear: both`.
- Nomor kategori dihitung oleh fungsi dengan variable scope `global`.

## 4. Halaman Data Peminjaman (`index.php`)

[Sisipkan screenshot daftar data dan hasil pencarian]

Penjelasan:
- Data ditampilkan dengan `while (mysqli_fetch_assoc(...))`.
- Nomor urut otomatis memakai fungsi dengan variable scope `static`.
- Pencarian memakai `input type="search"` dengan `method="GET"` dan parameter `$_GET['cari']`.
- Filter kategori dan kondisi (bonus) juga memakai parameter GET.
- Baris tabel genap diberi warna berbeda dengan `:nth-child(even)`.

## 5. Halaman Tambah Data (`tambah.php`)

[Sisipkan screenshot form tambah data]

Penjelasan:
- Input: `text` (kode dan nama alat), `number` (jumlah), `date`, `time`, `hidden` (nama petugas).
- `select` untuk kategori perangkat dan `datalist` untuk saran kode alat.
- `radio` untuk kondisi alat, `checkbox` untuk kelengkapan tambahan.
- Nilai checkbox digabung memakai `implode(", ", ...)` sebelum disimpan.
- Data dikirim dengan `method="POST"` dan disimpan memakai prepared statement.

## 6. Halaman Edit Data (`edit.php`)

[Sisipkan screenshot form edit data]

Penjelasan:
- Data lama diambil berdasarkan `$_GET['id']`.
- Dropdown memakai atribut `selected`, radio memakai `checked`.
- Checkbox memakai `in_array()` agar pilihan lama tetap tercentang.
- Perubahan disimpan memakai query `UPDATE` dengan prepared statement.

## 7. Halaman Hapus Data (`hapus.php`)

[Sisipkan screenshot konfirmasi hapus]

Penjelasan:
- Konfirmasi muncul sebelum data dihapus (JavaScript external `script.js`).
- Data dihapus berdasarkan `$_GET['id']` memakai prepared statement.
- Setelah dihapus, halaman kembali ke `index.php` dengan pesan sukses.

## 8. Halaman Logout (`logout.php`)

[Sisipkan screenshot setelah logout]

Penjelasan:
- Session dihapus dengan `session_unset()` dan `session_destroy()`.
- Halaman kembali ke `auth.php`.
- Seluruh halaman data tidak dapat dibuka sebelum login kembali.

## 9. Pengujian

| Pengujian | Hasil |
| :--- | :--- |
| Registrasi akun baru | Berhasil |
| Login dengan password salah | Ditolak dengan pesan error |
| Buka halaman data tanpa login | Dialihkan ke `auth.php` |
| Tambah data peminjaman | Data muncul pada tabel |
| Cari data | Data sesuai kata kunci |
| Edit data | Perubahan tersimpan |
| Hapus data | Data hilang dari tabel |
| Seluruh halaman | Tanpa pesan error/warning PHP dan SQL |

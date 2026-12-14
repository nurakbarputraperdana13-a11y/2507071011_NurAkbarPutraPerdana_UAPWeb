# SIM-LAB — Sistem Peminjaman Inventaris Laboratorium

UAP Pemrograman Berbasis Web (Pertemuan 16)
Program Studi D3 Manajemen Informatika — Jurusan Ilmu Komputer, Universitas Lampung

| Keterangan | Isi |
| :--- | :--- |
| Nama | Nur Akbar Putra Perdana |
| NPM | 2507071011 |
| Studi Kasus | A — SIM-LAB (NPM Ganjil) |
| Database | `db_uap_simlab` |

## Teknologi

- PHP Native 8.x
- MySQL / MariaDB
- HTML5 semantik
- CSS External (`style.css`)
- JavaScript External (`script.js`)

## Struktur File

| File | Fungsi |
| :--- | :--- |
| `koneksi.php` | Konstanta, array data, fungsi `global` & `static`, koneksi MySQL |
| `auth.php` | Registrasi dan login (password hash + prepared statement) |
| `logout.php` | Menghapus session lalu kembali ke login |
| `dashboard.php` | Ringkasan data, tabel jadwal piket (rowspan/colspan), tata tertib |
| `index.php` | Read data + pencarian GET + filter kategori/kondisi |
| `tambah.php` | Create data peminjaman |
| `edit.php` | Update data peminjaman |
| `hapus.php` | Delete data peminjaman |
| `style.css` | Seluruh aturan styling |
| `script.js` | Konfirmasi hapus data |
| `database.sql` | Struktur database dan data contoh |
| `assets/logo-lab.svg` | Logo laboratorium |

## Cara Menjalankan (Laragon / XAMPP)

1. Letakkan folder ini di `laragon/www` atau `htdocs`.
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin, lalu import file `database.sql`.
4. Buka `http://localhost/<nama-folder>/auth.php`.
5. Registrasi akun asisten laboratorium, lalu login.
6. Kelola data pada menu Dashboard dan Data Peminjaman.

## Alur Penggunaan

1. `auth.php` — registrasi akun baru (password minimal 6 karakter, disimpan dengan `password_hash()`).
2. Login memakai nama dan password (`password_verify()`).
3. `dashboard.php` menampilkan statistik, jadwal piket, dan tata tertib.
4. `index.php` menampilkan seluruh data, pencarian kata kunci, dan filter kategori/kondisi.
5. `tambah.php`, `edit.php`, dan `hapus.php` mengelola data peminjaman.
6. `logout.php` mengakhiri session.

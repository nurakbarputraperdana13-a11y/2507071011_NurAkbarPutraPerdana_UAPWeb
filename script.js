/**
 * script.js — SIM-LAB (JavaScript External)
 * Berisi konfirmasi sebelum menghapus data peminjaman.
 * Seluruh file ini dimuat lewat <script src="script.js"> pada tiap halaman.
 */
document.addEventListener('DOMContentLoaded', function () {
    var tombolHapus = document.querySelectorAll('.btn-hapus');

    tombolHapus.forEach(function (tombol) {
        tombol.addEventListener('click', function (event) {
            var namaAlat = tombol.getAttribute('data-nama') || 'data ini';
            var pesan = 'Hapus peminjaman "' + namaAlat + '"?\nTindakan ini tidak dapat dibatalkan.';

            if (!window.confirm(pesan)) {
                event.preventDefault();
            }
        });
    });
});

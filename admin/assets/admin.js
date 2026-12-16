/**
 * Perilaku umum halaman admin. Dipisah dari HTML agar Content-Security-Policy
 * bisa melarang skrip inline.
 */
(function () {
    'use strict';

    // Konfirmasi sebelum menjalankan aksi berbahaya: <a data-confirm="Pesan">
    document.addEventListener('click', function (event) {
        var link = event.target.closest && event.target.closest('[data-confirm]');
        if (link && !window.confirm(link.getAttribute('data-confirm'))) {
            event.preventDefault();
        }
    });

    // Merchandise: tambah kolom ukuran / gambar
    document.addEventListener('click', function (event) {
        var target = event.target.closest && event.target.closest('[data-add-size], [data-add-image]');
        if (!target) return;

        var input = document.createElement('input');
        input.classList.add('border', 'p-2', 'mr-2', 'mt-2');

        if (target.hasAttribute('data-add-size')) {
            input.type = 'text';
            input.name = 'sizes[]';
            input.placeholder = 'Ukuran (M, L, XL, dll)';
            input.maxLength = 50;
            document.getElementById('size-container').appendChild(input);
        } else {
            input.type = 'file';
            input.name = 'photos[]';
            input.accept = 'image/jpeg,image/png,image/webp,image/gif';
            document.getElementById('image-container').appendChild(input);
        }
    });
})();

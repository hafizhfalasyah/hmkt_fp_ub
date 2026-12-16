/**
 * Upload gambar admin:
 *  - Mengecilkan & mengompres gambar (JPEG/PNG/WebP) di browser sebelum dikirim,
 *    sehingga foto kamera berukuran besar tidak lagi melewati batas upload server.
 *  - Memvalidasi total ukuran file terhadap batas server (data-max-file / data-max-total
 *    pada <form data-upload-form>) dan menampilkan pesan yang jelas, bukan gagal diam-diam.
 */
(function () {
    'use strict';

    var MAX_DIMENSIONS = [1600, 1200, 900]; // sisi terpanjang (px), dicoba berurutan
    var TARGET_BYTES = 1.5 * 1024 * 1024;   // target ukuran setelah kompresi
    var SKIP_BELOW_BYTES = 600 * 1024;      // file sekecil ini tidak perlu diolah
    var JPEG_QUALITY = 0.85;
    var COMPRESSIBLE = /^image\/(jpeg|png|webp)$/;

    function formatBytes(bytes) {
        if (bytes >= 1048576) return (bytes / 1048576).toFixed(1) + ' MB';
        return Math.max(1, Math.round(bytes / 1024)) + ' KB';
    }

    function loadImage(file) {
        if (window.createImageBitmap) {
            return createImageBitmap(file, { imageOrientation: 'from-image' }).catch(function () {
                return loadWithImageElement(file);
            });
        }
        return loadWithImageElement(file);
    }

    function loadWithImageElement(file) {
        return new Promise(function (resolve, reject) {
            var url = URL.createObjectURL(file);
            var img = new Image();
            img.onload = function () { URL.revokeObjectURL(url); resolve(img); };
            img.onerror = function () { URL.revokeObjectURL(url); reject(new Error('Gambar tidak dapat dibaca')); };
            img.src = url;
        });
    }

    function hasTransparency(ctx, width, height) {
        var data = ctx.getImageData(0, 0, width, height).data;
        for (var i = 3; i < data.length; i += 4) {
            if (data[i] < 255) return true;
        }
        return false;
    }

    function toBlob(canvas, type, quality) {
        return new Promise(function (resolve) { canvas.toBlob(resolve, type, quality); });
    }

    function renameWithExtension(name, extension) {
        var base = name.replace(/\.[^.]+$/, '');
        return (base || 'gambar') + '.' + extension;
    }

    async function compressImage(file) {
        if (!COMPRESSIBLE.test(file.type)) return file;

        var image = await loadImage(file);
        var sourceWidth = image.width;
        var sourceHeight = image.height;
        var longest = Math.max(sourceWidth, sourceHeight);

        if (longest <= MAX_DIMENSIONS[0] && file.size <= SKIP_BELOW_BYTES) {
            if (image.close) image.close();
            return file;
        }

        var best = null;
        var transparent = false;

        for (var i = 0; i < MAX_DIMENSIONS.length; i++) {
            var scale = Math.min(1, MAX_DIMENSIONS[i] / longest);
            var width = Math.max(1, Math.round(sourceWidth * scale));
            var height = Math.max(1, Math.round(sourceHeight * scale));

            var canvas = document.createElement('canvas');
            canvas.width = width;
            canvas.height = height;
            var ctx = canvas.getContext('2d', { willReadFrequently: true });
            ctx.drawImage(image, 0, 0, width, height);

            if (i === 0) {
                transparent = file.type !== 'image/jpeg' && hasTransparency(ctx, width, height);
            }

            var type = transparent ? 'image/png' : 'image/jpeg';
            var blob = await toBlob(canvas, type, JPEG_QUALITY);
            if (!blob) break;
            if (!best || blob.size < best.size) best = blob;
            if (blob.size <= TARGET_BYTES) break;
        }

        if (image.close) image.close();

        // Jangan pernah mengganti dengan hasil yang lebih besar dari aslinya.
        if (!best || best.size >= file.size) return file;

        var extension = best.type === 'image/png' ? 'png' : 'jpg';
        return new File([best], renameWithExtension(file.name, extension), {
            type: best.type,
            lastModified: Date.now()
        });
    }

    function replaceInputFile(input, file) {
        var transfer = new DataTransfer();
        transfer.items.add(file);
        input.files = transfer.files;
    }

    function getNote(input) {
        var note = input.nextElementSibling;
        if (!note || !note.classList.contains('upload-note')) {
            note = document.createElement('span');
            note.className = 'upload-note text-sm text-gray-600 mr-2';
            input.insertAdjacentElement('afterend', note);
        }
        return note;
    }

    function getFormAlert(form) {
        var box = form.querySelector('.upload-alert');
        if (!box) {
            box = document.createElement('div');
            box.className = 'upload-alert hidden border bg-red-100 border-red-400 text-red-800 px-4 py-3 rounded mb-4';
            box.setAttribute('role', 'alert');
            form.insertBefore(box, form.firstChild);
        }
        return box;
    }

    function showFormError(form, message) {
        var box = getFormAlert(form);
        box.textContent = message;
        box.classList.remove('hidden');
        box.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
    }

    function clearFormError(form) {
        var box = form.querySelector('.upload-alert');
        if (box) box.classList.add('hidden');
    }

    function setBusy(form, busy) {
        var pending = (parseInt(form.dataset.pending || '0', 10) || 0) + (busy ? 1 : -1);
        form.dataset.pending = String(Math.max(0, pending));
        var disabled = pending > 0;
        form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (button) {
            button.disabled = disabled;
            button.classList.toggle('opacity-50', disabled);
            button.classList.toggle('cursor-not-allowed', disabled);
        });
    }

    async function handleFileChange(input) {
        var form = input.form;
        var file = input.files && input.files[0];
        var note = getNote(input);
        note.textContent = '';
        if (form) clearFormError(form);
        if (!file) return;

        if (!/^image\//.test(file.type) || !COMPRESSIBLE.test(file.type)) {
            note.textContent = formatBytes(file.size);
            return;
        }

        if (form) setBusy(form, true);
        note.textContent = 'Memproses gambar...';
        try {
            var result = await compressImage(file);
            if (result !== file) {
                replaceInputFile(input, result);
                note.textContent = 'Dikompresi: ' + formatBytes(file.size) + ' → ' + formatBytes(result.size);
            } else {
                note.textContent = formatBytes(file.size);
            }
        } catch (error) {
            // Biarkan file asli; validasi ukuran saat submit tetap berlaku.
            note.textContent = formatBytes(file.size);
        } finally {
            if (form) setBusy(form, false);
        }
    }

    function validateBeforeSubmit(event) {
        var form = event.target;
        if (!form.matches || !form.matches('form[data-upload-form]')) return;

        var maxFile = parseInt(form.dataset.maxFile || '0', 10);
        var maxTotal = parseInt(form.dataset.maxTotal || '0', 10);
        var total = 0;
        var problem = '';

        form.querySelectorAll('input[type="file"]').forEach(function (input) {
            Array.prototype.forEach.call(input.files || [], function (file) {
                total += file.size;
                if (!problem && maxFile && file.size > maxFile) {
                    problem = 'File "' + file.name + '" (' + formatBytes(file.size) +
                        ') melebihi batas upload server (' + formatBytes(maxFile) + ').';
                }
            });
        });

        // Sisakan ruang untuk field teks dan overhead multipart.
        if (!problem && maxTotal && total > maxTotal - 64 * 1024) {
            problem = 'Total ukuran file (' + formatBytes(total) +
                ') melebihi batas server (' + formatBytes(maxTotal) + '). Pilih file yang lebih kecil.';
        }

        if (problem) {
            event.preventDefault();
            showFormError(form, problem);
        }
    }

    document.addEventListener('change', function (event) {
        var input = event.target;
        if (input && input.matches && input.matches('form[data-upload-form] input[type="file"]')) {
            handleFileChange(input);
        }
    });

    document.addEventListener('submit', validateBeforeSubmit, true);
})();

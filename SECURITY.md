# Keamanan & Panduan Deploy

## Persyaratan
- **PHP 8.5.12+** (atau 8.4.27+, 8.3.36+, 8.2.35+). Versi lebih lama rentan terhadap CVE-2026-109618/109619 ("PHP2Shell").
  Dashboard admin menampilkan peringatan jika server memakai PHP yang belum di-patch.
- HTTPS aktif. Cookie sesi otomatis `Secure` bila diakses lewat HTTPS.

## Yang sudah diterapkan di kode
- Upload: validasi isi file (finfo + getimagesize), nama file acak, gambar di-encode ulang (EXIF/GPS dibuang), folder upload melarang eksekusi skrip.
- Admin: CSRF token, login dibatasi 5 percobaan/15 menit per email (20 per IP), timeout sesi (1 jam idle / 12 jam), sesi otomatis tidak berlaku bila password diganti atau akun dihapus, CSP ketat (hanya skrip dari domain sendiri), `Cache-Control: no-store`.
- Tidak ada skrip pihak ketiga: Tailwind dikompilasi lokal (`css/output.css`), AOS/Swiper/Ionicons ada di `vendor/`.
- Registrasi admin hanya dari dalam panel (harus login). Ganti password dan hapus akun lain di menu **Akun Admin**.

## Checklist produksi
1. Pilih PHP 8.5 di cPanel → MultiPHP Manager, lalu pastikan dashboard admin tidak menampilkan peringatan.
2. **Jangan menimpa `config.php` server** saat deploy. Pakai user database dengan hak minimal (SELECT/INSERT/UPDATE/DELETE) hanya pada database situs.
3. Ganti semua password (cPanel, FTP, MySQL, admin) jika pernah ada penyusupan; hapus akun admin yang tidak dikenal.
4. Pastikan `admin/includes/cache/` dapat ditulis server tetapi tidak bisa diakses dari web (sudah dilindungi `admin/includes/.htaccess`).
5. Tambahkan blok berikut ke `public_html/.htaccess` **di luar** blok `cPanel-generated handler` (jangan ditimpa/dihapus, blok itu menyimpan pilihan versi PHP):

```apache
# --- Keamanan tambahan ---
Options -Indexes
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Blokir file sensitif / dotfile / log / dump database
<FilesMatch "(^\.|\.(sql|log|md|ini|bak|old|orig|sh|ya?ml|lock)$|^error_log$|^tailwind\.config\.js$)">
    Require all denied
</FilesMatch>
RedirectMatch 404 /\.git
```

## Memperbarui CSS
Setelah mengubah kelas Tailwind di file PHP/JS:
```
npx tailwindcss@3.4.17 -i css/input.css -o css/output.css --minify
```

## Melaporkan celah
Hubungi pengelola repositori secara pribadi (jangan membuat issue publik).

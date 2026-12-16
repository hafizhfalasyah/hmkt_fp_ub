<?php
/**
 * Helper bersama untuk seluruh halaman admin:
 * sesi + autentikasi, escape output, flash message, CSRF, dan penanganan upload.
 */

// ---------------------------------------------------------------------------
// Sesi & autentikasi
// ---------------------------------------------------------------------------

/** Header keamanan untuk seluruh halaman admin (CSP ketat: hanya skrip dari domain sendiri). */
function admin_security_headers(): void
{
    if (headers_sent()) {
        return;
    }
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; "
        . "style-src 'self' https://fonts.googleapis.com; font-src https://fonts.gstatic.com; "
        . "img-src 'self' data: blob:; connect-src 'self'; object-src 'none'; "
        . "base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
    header('X-Frame-Options: DENY');
    header('X-Robots-Tag: noindex, nofollow');
    // Halaman admin memuat data sensitif: jangan disimpan di cache browser/proxy.
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
}

function admin_session_start(): void
{
    admin_security_headers();
    if (session_status() === PHP_SESSION_NONE) {
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

        // Cookie sesi: tidak bisa dibaca JavaScript, tidak ikut request lintas-situs,
        // hanya lewat HTTPS bila situs memakai HTTPS, dan ID sesi hanya dari cookie.
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => $https,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        session_start();
    }
}

/**
 * Peringatan jika versi PHP belum memuat perbaikan CVE-2026-109618 / CVE-2026-109619
 * ("PHP2Shell", RCE kritis). Versi perbaikan: 8.5.12, 8.4.27, 8.3.36, 8.2.35.
 * Mengembalikan null jika versi PHP sudah aman.
 */
function php_security_notice(): ?string
{
    $fixed = ['8.5' => '8.5.12', '8.4' => '8.4.27', '8.3' => '8.3.36', '8.2' => '8.2.35'];
    $branch = PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION;

    if (isset($fixed[$branch])) {
        if (version_compare(PHP_VERSION, $fixed[$branch], '>=')) {
            return null;
        }
        return 'PHP ' . PHP_VERSION . ' belum memuat perbaikan celah kritis CVE-2026-109618/109619. '
            . 'Perbarui minimal ke ' . $fixed[$branch] . ' (atau pilih versi PHP terbaru di MultiPHP Manager).';
    }
    if (version_compare(PHP_VERSION, '8.2.0', '<')) {
        return 'PHP ' . PHP_VERSION . ' sudah tidak didukung dan rentan terhadap CVE-2026-109618/109619. '
            . 'Segera pindah ke PHP 8.5 (atau 8.4/8.3 versi terbaru).';
    }
    return null;
}

/** Panjang minimal password admin. */
const MIN_PASSWORD_LENGTH = 10;

/** Batas waktu sesi admin (detik). */
const ADMIN_IDLE_TIMEOUT = 3600;      // 1 jam tanpa aktivitas
const ADMIN_ABSOLUTE_TIMEOUT = 43200; // maksimal 12 jam sejak login

/** Sidik jari hash password: sesi otomatis tidak berlaku bila password diganti/akun dihapus. */
function password_fingerprint(string $password_hash): string
{
    return hash('sha256', $password_hash);
}

function destroy_admin_session(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 42000,
            'path'     => $p['path'],
            'domain'   => $p['domain'],
            'secure'   => $p['secure'],
            'httponly' => $p['httponly'],
            'samesite' => $p['samesite'] ?: 'Lax',
        ]);
    }
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}

/**
 * Wajib login. Memeriksa timeout sesi dan memastikan akun masih ada serta password-nya
 * belum berubah sejak sesi dibuat (sesi lama/curian otomatis tidak berlaku lagi).
 * Panggil setelah config.php dimuat ($conn tersedia).
 */
function require_admin(): void
{
    global $conn;
    admin_session_start();

    $valid = !empty($_SESSION['admin_logged_in']) && !empty($_SESSION['admin_id']);

    if ($valid) {
        $now = time();
        if ($now - (int) ($_SESSION['last_active'] ?? 0) > ADMIN_IDLE_TIMEOUT
            || $now - (int) ($_SESSION['login_time'] ?? 0) > ADMIN_ABSOLUTE_TIMEOUT) {
            $valid = false;
        }
    }

    if ($valid && isset($conn)) {
        $stmt = $conn->prepare("SELECT password FROM admin WHERE id = ?");
        $id = (int) $_SESSION['admin_id'];
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$row || !hash_equals((string) ($_SESSION['pwfp'] ?? ''), password_fingerprint($row['password']))) {
            $valid = false;
        }
    }

    if (!$valid) {
        destroy_admin_session();
        header("Location: login.php");
        exit();
    }

    $_SESSION['last_active'] = time();
}

// ---------------------------------------------------------------------------
// Pembatasan percobaan login (brute-force) berbasis file, tanpa perubahan database
// ---------------------------------------------------------------------------

const THROTTLE_WINDOW = 900; // 15 menit

function throttle_path(string $key): string
{
    return __DIR__ . '/cache/' . hash('sha256', $key) . '.json';
}

function throttle_read(string $key): array
{
    $file = throttle_path($key);
    $data = is_file($file) ? json_decode((string) @file_get_contents($file), true) : null;
    if (!is_array($data) || time() - (int) ($data['first'] ?? 0) > THROTTLE_WINDOW) {
        return ['count' => 0, 'first' => 0];
    }
    return ['count' => (int) $data['count'], 'first' => (int) $data['first']];
}

/** Sisa detik pemblokiran (0 = tidak diblokir). */
function throttle_blocked(string $key, int $max): int
{
    $state = throttle_read($key);
    if ($state['count'] >= $max) {
        return max(1, $state['first'] + THROTTLE_WINDOW - time());
    }
    return 0;
}

function throttle_hit(string $key): void
{
    $dir = __DIR__ . '/cache';
    if (!is_dir($dir) && !@mkdir($dir, 0700, true) && !is_dir($dir)) {
        error_log('[admin] throttle: folder cache tidak dapat dibuat');
        return;
    }
    $fh = @fopen(throttle_path($key), 'c+');
    if (!$fh) {
        return;
    }
    if (flock($fh, LOCK_EX)) {
        $state = json_decode((string) stream_get_contents($fh), true);
        if (!is_array($state) || time() - (int) ($state['first'] ?? 0) > THROTTLE_WINDOW) {
            $state = ['count' => 0, 'first' => time()];
        }
        $state['count'] = (int) $state['count'] + 1;
        ftruncate($fh, 0);
        rewind($fh);
        fwrite($fh, json_encode($state));
        fflush($fh);
        flock($fh, LOCK_UN);
    }
    fclose($fh);

    // Bersihkan catatan lama sesekali
    if (random_int(1, 50) === 1) {
        foreach (glob($dir . '/*.json') ?: [] as $old) {
            if (filemtime($old) < time() - 86400) {
                @unlink($old);
            }
        }
    }
}

function throttle_reset(string $key): void
{
    @unlink(throttle_path($key));
}

function client_ip(): string
{
    // Hanya REMOTE_ADDR: header seperti X-Forwarded-For bisa dipalsukan klien.
    return (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
}

/** Hash bcrypt acak untuk menyamakan waktu respon saat email tidak terdaftar. */
const DUMMY_PASSWORD_HASH = '$2y$10$otq/KK0nSY5/iszKycXr5.rxcAvi.oQ1FzZgmpgxNdrrpOU1aEEbK';

// ---------------------------------------------------------------------------
// Output & redirect
// ---------------------------------------------------------------------------

/** Escape output HTML. */
function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header("Location: " . $url);
    exit();
}

/** Halaman ke-N dari query string, selalu bilangan bulat >= 1. */
function current_page(): int
{
    return max(1, (int) ($_GET['page'] ?? 1));
}

// ---------------------------------------------------------------------------
// Flash message (ditampilkan sekali setelah redirect)
// ---------------------------------------------------------------------------

function flash_set(string $type, string $message): void
{
    admin_session_start();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function flash_render(): string
{
    admin_session_start();
    if (empty($_SESSION['flash'])) {
        return '';
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    $class = $flash['type'] === 'success'
        ? 'bg-green-100 border-green-400 text-green-800'
        : 'bg-red-100 border-red-400 text-red-800';

    return '<div role="alert" class="border ' . $class . ' px-4 py-3 rounded mb-6">'
        . e($flash['message']) . '</div>';
}

// ---------------------------------------------------------------------------
// CSRF
// ---------------------------------------------------------------------------

function csrf_token(): string
{
    admin_session_start();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_valid(?string $token): bool
{
    admin_session_start();
    return is_string($token) && $token !== ''
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/** Query string token untuk tautan aksi berbahaya (hapus). */
function csrf_query(): string
{
    return 'csrf_token=' . urlencode(csrf_token());
}

/**
 * Wajib dipanggil sebelum memproses POST / aksi hapus.
 * Jika token tidak valid, kembali ke halaman dengan pesan error.
 */
function csrf_guard(string $redirect_to, ?string $token): void
{
    if (!csrf_valid($token)) {
        flash_set('error', 'Sesi formulir tidak valid atau sudah kedaluwarsa. Silakan muat ulang halaman lalu coba lagi.');
        redirect($redirect_to);
    }
}

// ---------------------------------------------------------------------------
// Batas upload server
// ---------------------------------------------------------------------------

function ini_bytes($value): int
{
    $value = trim((string) $value);
    if ($value === '') {
        return 0;
    }
    $number = (float) $value;
    switch (strtolower(substr($value, -1))) {
        case 'g': $number *= 1024;
        // no break
        case 'm': $number *= 1024;
        // no break
        case 'k': $number *= 1024;
    }
    return (int) $number;
}

function format_bytes(int $bytes): string
{
    if ($bytes >= 1048576) {
        return round($bytes / 1048576, 1) . ' MB';
    }
    return max(1, (int) round($bytes / 1024)) . ' KB';
}

/** Batas efektif upload: file tunggal dan total satu request. */
function upload_limits(): array
{
    $file = ini_bytes(ini_get('upload_max_filesize'));
    $post = ini_bytes(ini_get('post_max_size'));

    return [
        'file' => $file > 0 ? $file : PHP_INT_MAX,
        'post' => $post > 0 ? $post : PHP_INT_MAX,
    ];
}

/**
 * Jika total request melebihi post_max_size, PHP membuang seluruh $_POST dan
 * $_FILES sehingga form tampak "tidak melakukan apa-apa". Deteksi kondisi itu
 * dan kembalikan pesan yang jelas.
 */
function post_overflow_message(): ?string
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        return null;
    }
    $length = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
    if ($length > 0 && empty($_POST) && empty($_FILES)) {
        $limits = upload_limits();
        return 'Data tidak tersimpan karena total ukuran file (' . format_bytes($length)
            . ') melebihi batas server (' . format_bytes($limits['post'])
            . '). Gunakan gambar yang lebih kecil lalu coba lagi.';
    }
    return null;
}

/** Panggil di awal halaman admin yang memiliki form upload. */
function guard_post_overflow(string $redirect_to): void
{
    $message = post_overflow_message();
    if ($message !== null) {
        flash_set('error', $message);
        redirect($redirect_to);
    }
}

// ---------------------------------------------------------------------------
// Upload file
// ---------------------------------------------------------------------------

function upload_error_message(int $code, string $label): string
{
    $limits = upload_limits();
    switch ($code) {
        case UPLOAD_ERR_INI_SIZE:
            return "$label melebihi batas ukuran upload server (" . format_bytes($limits['file']) . ").";
        case UPLOAD_ERR_FORM_SIZE:
            return "$label melebihi batas ukuran yang diizinkan formulir.";
        case UPLOAD_ERR_PARTIAL:
            return "$label hanya terunggah sebagian. Silakan coba lagi.";
        case UPLOAD_ERR_NO_TMP_DIR:
            return "Folder sementara upload tidak tersedia di server.";
        case UPLOAD_ERR_CANT_WRITE:
            return "Server gagal menulis $label ke disk.";
        case UPLOAD_ERR_EXTENSION:
            return "Upload $label dihentikan oleh ekstensi PHP di server.";
        default:
            return "Terjadi kesalahan saat mengunggah $label.";
    }
}

/** Batas resolusi gambar (piksel) untuk mencegah gambar bom yang menghabiskan memori. */
const MAX_IMAGE_PIXELS = 36000000;

/**
 * Re-encode gambar dengan GD sehingga metadata (EXIF/GPS) hilang. Orientasi EXIF diterapkan lebih dulu.
 * @return bool true jika berhasil menulis $target
 */
function reencode_image(string $source, string $mime, string $target): bool
{
    if (!function_exists('imagecreatefromstring') || !in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
        return false;
    }
    @ini_set('memory_limit', '512M');
    try {
        $data = @file_get_contents($source);
        $image = $data === false ? false : @imagecreatefromstring($data);
        unset($data);
        if (!$image) {
            return false;
        }

        if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
            $exif = @exif_read_data($source);
            $angle = [3 => 180, 6 => -90, 8 => 90][(int) ($exif['Orientation'] ?? 1)] ?? 0;
            if ($angle !== 0) {
                $rotated = imagerotate($image, $angle, 0);
                if ($rotated) {
                    $image = $rotated;
                }
            }
        }

        if ($mime === 'image/png' || $mime === 'image/webp') {
            imagealphablending($image, false);
            imagesavealpha($image, true);
        }

        switch ($mime) {
            case 'image/jpeg': $ok = imagejpeg($image, $target, 88); break;
            case 'image/png':  $ok = imagepng($image, $target, 6); break;
            default:           $ok = function_exists('imagewebp') && imagewebp($image, $target, 88);
        }
        unset($image);
        if (!$ok && is_file($target)) {
            @unlink($target);
        }
        return (bool) $ok;
    } catch (Throwable $e) {
        error_log('[admin] reencode_image: ' . $e->getMessage());
        if (is_file($target)) {
            @unlink($target);
        }
        return false;
    }
}

/** Nama file aman: huruf/angka/titik/strip/underscore saja. */
function safe_upload_name(string $original, string $extension): string
{
    $base = pathinfo($original, PATHINFO_FILENAME);
    $base = preg_replace('/[^A-Za-z0-9_-]+/', '_', $base);
    $base = trim((string) $base, '_');
    if ($base === '') {
        $base = 'file';
    }
    $base = substr($base, 0, 60);
    return time() . '_' . bin2hex(random_bytes(3)) . '_' . $base . '.' . $extension;
}

/**
 * Simpan satu file upload setelah divalidasi.
 *
 * @param array  $file       Entri dari $_FILES (satu file).
 * @param string $dir        Folder tujuan absolut (diakhiri slash).
 * @param string $rel_prefix Prefix path relatif yang disimpan di database, mis. "program/".
 * @param array  $allowed    Peta mime => ekstensi yang diizinkan.
 * @param string $label      Nama field untuk pesan error.
 * @return array [path relatif atau null, pesan error atau null]
 *               [null, null] berarti tidak ada file yang dipilih.
 */
function save_upload(array $file, string $dir, string $rel_prefix, array $allowed, string $label): array
{
    $code = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($code === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }
    if ($code !== UPLOAD_ERR_OK) {
        return [null, upload_error_message((int) $code, $label)];
    }

    $tmp = $file['tmp_name'] ?? '';
    if ($tmp === '' || !is_uploaded_file($tmp)) {
        return [null, "$label tidak valid."];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmp);
    if (!isset($allowed[$mime])) {
        return [null, "$label harus berformat " . strtoupper(implode(', ', array_unique(array_values($allowed)))) . "."];
    }

    // Untuk gambar, pastikan benar-benar bisa dibaca sebagai gambar dan tidak berukuran ekstrem.
    $dimensions = null;
    if (strpos($mime, 'image/') === 0) {
        $dimensions = @getimagesize($tmp);
        if ($dimensions === false) {
            return [null, "$label bukan gambar yang valid."];
        }
        if ($dimensions[0] * $dimensions[1] > MAX_IMAGE_PIXELS) {
            return [null, "Resolusi $label terlalu besar (maksimal " . (MAX_IMAGE_PIXELS / 1000000) . " megapiksel)."];
        }
    }

    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        return [null, "Folder penyimpanan $label tidak dapat dibuat."];
    }

    $name = safe_upload_name((string) ($file['name'] ?? ''), $allowed[$mime]);

    // Simpan ulang gambar (JPEG/PNG/WebP) lewat GD: membuang metadata EXIF (termasuk lokasi GPS)
    // dan data tersisip lain. Jika GD tidak tersedia/gagal, simpan file asli yang sudah tervalidasi.
    $saved = $dimensions !== null && reencode_image($tmp, $mime, $dir . $name);
    if (!$saved && !move_uploaded_file($tmp, $dir . $name)) {
        return [null, "Server gagal menyimpan $label. Periksa izin tulis folder upload."];
    }
    @chmod($dir . $name, 0644);

    return [$rel_prefix . $name, null];
}

function save_image_upload(array $file, string $dir, string $rel_prefix, string $label = 'Foto'): array
{
    return save_upload($file, $dir, $rel_prefix, [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ], $label);
}

function save_pdf_upload(array $file, string $dir, string $rel_prefix, string $label = 'File PDF'): array
{
    return save_upload($file, $dir, $rel_prefix, ['application/pdf' => 'pdf'], $label);
}

/**
 * Hapus file upload berdasarkan path relatif dari database.
 * Hanya file di dalam folder admin/<subfolder>/ yang boleh dihapus.
 */
function delete_upload(?string $relative_path, string $subfolder): void
{
    if ($relative_path === null || $relative_path === '') {
        return;
    }
    $base = realpath(__DIR__ . '/../' . $subfolder);
    $target = realpath(__DIR__ . '/../' . $relative_path);
    if ($base === false || $target === false || !is_file($target)) {
        return;
    }
    if (strpos($target, $base . DIRECTORY_SEPARATOR) !== 0) {
        return;
    }
    @unlink($target);
}

/** Susun ulang $_FILES['x'] multi-file menjadi daftar file tunggal. */
function normalize_files(array $files): array
{
    $result = [];
    if (!isset($files['name']) || !is_array($files['name'])) {
        return $result;
    }
    foreach (array_keys($files['name']) as $i) {
        $result[] = [
            'name'     => $files['name'][$i],
            'type'     => $files['type'][$i] ?? '',
            'tmp_name' => $files['tmp_name'][$i] ?? '',
            'error'    => $files['error'][$i] ?? UPLOAD_ERR_NO_FILE,
            'size'     => $files['size'][$i] ?? 0,
        ];
    }
    return $result;
}

/** Catat error teknis ke log server dan kembalikan pesan ramah untuk pengguna. */
function db_error_message(Throwable $e, string $action): string
{
    error_log('[admin] ' . $action . ': ' . $e->getMessage());
    return 'Gagal ' . $action . ' karena kesalahan database. Silakan coba lagi.';
}

// ---------------------------------------------------------------------------
// Form upload & pagination (dipakai di tampilan)
// ---------------------------------------------------------------------------

/** Atribut <form> untuk skrip kompresi/validasi upload di browser. */
function upload_form_attrs(): string
{
    $limits = upload_limits();
    $file = min($limits['file'], PHP_INT_MAX - 1);
    $post = min($limits['post'], PHP_INT_MAX - 1);
    return 'enctype="multipart/form-data" data-upload-form data-max-file="' . $file . '" data-max-total="' . $post . '"';
}

function render_pagination(int $page, int $total_pages): string
{
    $total_pages = max(1, $total_pages);
    $html = '<div class="mt-4 flex justify-center">';
    if ($page > 1) {
        $html .= '<a href="?page=' . ($page - 1) . '" class="px-4 py-2 bg-blue-500 text-white rounded mr-2">Previous</a>';
    }
    $html .= '<span class="px-4 py-2 bg-gray-200 rounded">Page ' . $page . ' of ' . $total_pages . '</span>';
    if ($page < $total_pages) {
        $html .= '<a href="?page=' . ($page + 1) . '" class="px-4 py-2 bg-blue-500 text-white rounded ml-2">Next</a>';
    }
    return $html . '</div>';
}

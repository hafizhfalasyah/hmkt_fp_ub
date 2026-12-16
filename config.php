<?php
    // Konfigurasi database.
    // Nilai bawaan dipakai di hosting; untuk lingkungan lokal/pengujian
    // cukup set environment variable DB_HOST, DB_USER, DB_PASS, DB_NAME
    // tanpa perlu mengubah file ini.
    $host   = getenv('DB_HOST') !== false ? getenv('DB_HOST') : "localhost";
    $user   = getenv('DB_USER') !== false ? getenv('DB_USER') : "hmkt_ub";
    $pass   = getenv('DB_PASS') !== false ? getenv('DB_PASS') : "";
    $dbname = getenv('DB_NAME') !== false ? getenv('DB_NAME') : "hmkt_ub";

    // Header keamanan dasar untuk semua halaman (admin menambah CSP yang lebih ketat sendiri).
    if (!headers_sent()) {
        header_remove('X-Powered-By');
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=()');
        header("Content-Security-Policy: base-uri 'self'; object-src 'none'; frame-ancestors 'self'; form-action 'self'");
        if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
            header('Strict-Transport-Security: max-age=31536000');
        }
    }

    // Laporkan error mysqli sebagai exception (perilaku bawaan PHP 8.1+),
    // supaya halaman admin bisa menangkap dan menampilkan pesan yang jelas.
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        $conn = new mysqli($host, $user, $pass, $dbname);
    } catch (mysqli_sql_exception $e) {
        error_log("Koneksi database gagal: " . $e->getMessage());
        http_response_code(500);
        die("Koneksi database gagal. Silakan coba lagi nanti.");
    }
?>

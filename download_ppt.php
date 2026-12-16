<?php
    include 'config.php'; // Panggil file koneksi database

    // Hanya ID numerik yang diterima
    if (!isset($_GET['id']) || !ctype_digit((string) $_GET['id'])) {
        http_response_code(400);
        exit("ID Study Group tidak valid.");
    }
    $study_group_id = (int) $_GET['id'];

    // Query untuk mengambil data pdf berdasarkan ID
    $stmt = $conn->prepare("SELECT pdf FROM study_group WHERE id = ?");
    $stmt->bind_param("i", $study_group_id);
    $stmt->execute();
    $stmt->bind_result($pdf_path);
    $stmt->fetch();
    $stmt->close();

    // File harus berada di dalam admin/study_group/pdf/ dan berekstensi .pdf
    // (path berasal dari database, jadi tetap divalidasi terhadap path traversal).
    $base = realpath(__DIR__ . "/admin/study_group/pdf");
    $file = $pdf_path ? realpath(__DIR__ . "/admin/" . $pdf_path) : false;

    if ($base === false || $file === false || !is_file($file)
        || strpos($file, $base . DIRECTORY_SEPARATOR) !== 0
        || strtolower(pathinfo($file, PATHINFO_EXTENSION)) !== 'pdf') {
        http_response_code(404);
        exit("File PDF tidak ditemukan.");
    }

    // Nama file download: buang karakter kontrol/kutip agar header tidak bisa disisipi
    $name = preg_replace('/[\x00-\x1F\x7F"\\\\\/]+/', '_', basename($file));
    $ascii = preg_replace('/[^A-Za-z0-9._-]+/', '_', $name);

    header("Content-Type: application/pdf");
    header("Content-Disposition: attachment; filename=\"" . $ascii . "\"; filename*=UTF-8''" . rawurlencode($name));
    header("Content-Length: " . filesize($file));
    header("X-Content-Type-Options: nosniff");

    readfile($file);
    exit();

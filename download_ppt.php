<?php
    include 'config.php'; // Panggil file koneksi database

    // Pastikan ID ada di URL
    if (isset($_GET['id'])) {
        $study_group_id = $_GET['id'];

        // Query untuk mengambil data pdf berdasarkan ID
        $query = "SELECT pdf FROM study_group WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $study_group_id);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($pdf_path);
        $stmt->fetch();

        // Pastikan file PDF ditemukan
        if ($pdf_path && file_exists(__DIR__ . "/admin/" . $pdf_path)) {
            // Set header untuk download file PDF
            header("Content-Type: application/pdf");
            header("Content-Disposition: attachment; filename=\"" . basename($pdf_path) . "\"");
            header("Content-Length: " . filesize(__DIR__ . "/admin/" . $pdf_path));

            // Output file
            readfile(__DIR__ . "/admin/" . $pdf_path);
            exit();
        } else {
            echo "File PDF tidak ditemukan.";
        }
    } else {
        echo "ID Study Group tidak diberikan.";
    }
?>
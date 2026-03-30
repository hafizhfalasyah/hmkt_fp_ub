<?php
    $host = "localhost";
    $user = "hmkt_ub";
    $pass = "";
    $dbname = "hmkt_ub";

    $conn = new mysqli($host, $user, $pass, $dbname);

    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }
?>
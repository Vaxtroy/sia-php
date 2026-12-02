<?php

declare(strict_types=1);

// koneksi.php
$dbHost = "sql306.infinityfree.com";
$dbUser = "if0_43592901";
$dbPass = "leonardKey23";
$dbName = "if0_43592901_sia2026";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $con = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    $con->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    error_log("Koneksi database gagal: " . $e->getMessage());
    die("Terjadi kesalahan koneksi ke database. Silakan coba beberapa saat lagi.");
}

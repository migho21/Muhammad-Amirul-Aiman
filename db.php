<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "eclinic";

// Aktifkan laporan error MySQLi
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Buat sambungan
    $conn = new mysqli($servername, $username, $password, $dbname);
    $conn->set_charset("utf8mb4"); // Elak masalah encoding
} catch (Exception $e) {
    // Tunjuk error jika sambungan gagal
    die("❌ falure to connecting database: " . $e->getMessage());
}

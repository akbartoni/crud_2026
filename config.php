<?php
// ===============================
// KONFIGURASI DATABASE AWS RDS
// ===============================

$db_host = "database-1.cxfrrmzpk4i8d.us-east-1.rds.amazonaws.com"; // Endpoint RDS
$db_user = "admin";        // Username RDS
$db_pass = "12345678";     // Password RDS
$db_name = "db_baru";   // Nama database di RDS

// ===============================
// MEMBUAT KONEKSI DATABASE
// ===============================
$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);

// ===============================
// CEK KONEKSI
// ===============================
if ($mysqli->connect_error) {
    // Mode debugging (jangan dipakai di produksi)
    ini_set('display_errors', 1);
    error_reporting(E_ALL);

    die("Koneksi database gagal: " . $mysqli->connect_error);
}
?>

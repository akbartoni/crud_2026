<?php
include 'config.php';

$nama    = $_POST['nama'];
$ruang   = $_POST['ruang'];
$tanggal = $_POST['tanggal'];

mysqli_query($conn, "INSERT INTO peminjaman VALUES('', '$nama', '$ruang', '$tanggal')");

header("Location: index.php");
?>

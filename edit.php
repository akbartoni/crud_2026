<?php
include 'config.php';
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM peminjaman WHERE id='$id'");
$d = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning">
            <h4>✏️ Edit Peminjaman</h4>
        </div>

        <div class="card-body">
            <form action="proses_edit.php" method="post">
                <input type="hidden" name="id" value="<?= $d['id']; ?>">

                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" value="<?= $d['nama']; ?>" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Ruang</label>
                    <input type="text" name="ruang" value="<?= $d['ruang']; ?>" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" value="<?= $d['tanggal']; ?>" class="form-control">
                </div>

                <button class="btn btn-warning">Update</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>

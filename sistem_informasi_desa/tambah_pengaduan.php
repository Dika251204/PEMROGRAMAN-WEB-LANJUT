<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}

if (isset($_POST['simpan'])) {

    mysqli_query($conn, "INSERT INTO pengaduan (nik, isi_pengaduan, tanggal, status)
    VALUES (
        '$_POST[nik]',
        '$_POST[isi_pengaduan]',
        '$_POST[tanggal]',
        '$_POST[status]'
    )");

    header("Location: pengaduan.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pengaduan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">
    <h1>Tambah Data Pengaduan</h1>

    <form method="POST">

        <input type="text" name="nik" placeholder="NIK Penduduk" required><br><br>

        <input type="text" name="isi_pengaduan" placeholder="Isi Pengaduan" required><br><br>

        <input type="date" name="tanggal" required><br><br>

        <input type="text" name="status" placeholder="Status"><br><br>

        <button type="submit" name="simpan">Simpan</button>
        <a href="pengaduan.php">Kembali</a>

    </form>
</div>

</body>
</html>
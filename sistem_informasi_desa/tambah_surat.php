<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}

if (isset($_POST['simpan'])) {

    mysqli_query($conn, "INSERT INTO surat (nik, jenis_surat, tanggal_pengajuan, status)
    VALUES (
        '$_POST[nik]',
        '$_POST[jenis_surat]',
        '$_POST[tanggal_pengajuan]',
        '$_POST[status]'
    )");

    header("Location: surat.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Surat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">
    <h1>Tambah Data Surat</h1>

    <form method="POST">

        <input type="text" name="nik" placeholder="NIK Penduduk" required><br><br>

        <input type="text" name="jenis_surat" placeholder="Jenis Surat" required><br><br>

        <input type="date" name="tanggal_pengajuan" required><br><br>

        <input type="text" name="status" placeholder="Status"><br><br>

        <button type="submit" name="simpan">Simpan</button>
        <a href="surat.php">Kembali</a>

    </form>
</div>

</body>
</html>
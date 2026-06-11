<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}

if (isset($_POST['simpan'])) {

    mysqli_query($conn, "INSERT INTO penduduk VALUES(
        '$_POST[nik]',
        '$_POST[no_kk]',
        '$_POST[nama]',
        '$_POST[jk]',
        '$_POST[tempat_lahir]',
        '$_POST[tanggal_lahir]',
        '$_POST[alamat]',
        '$_POST[pekerjaan]'
    )");

    header("Location: penduduk.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Penduduk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">
    <h1>Tambah Data Penduduk</h1>

    <form method="POST">

        <input type="text" name="nik" placeholder="NIK" required><br><br>

        <input type="text" name="no_kk" placeholder="No KK"><br><br>

        <input type="text" name="nama" placeholder="Nama" required><br><br>

        <input type="text" name="jk" placeholder="Jenis Kelamin"><br><br>

        <input type="text" name="tempat_lahir" placeholder="Tempat Lahir"><br><br>

        <input type="date" name="tanggal_lahir"><br><br>

        <input type="text" name="alamat" placeholder="Alamat"><br><br>

        <input type="text" name="pekerjaan" placeholder="Pekerjaan"><br><br>

        <button type="submit" name="simpan">Simpan</button>
        <a href="penduduk.php">Kembali</a>

    </form>
</div>

</body>
</html>
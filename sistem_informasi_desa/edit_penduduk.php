<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}

$nik = $_GET['nik'];
$data = mysqli_query($conn, "SELECT * FROM penduduk WHERE nik='$nik'");
$d = mysqli_fetch_array($data);

if (isset($_POST['update'])) {

    mysqli_query($conn, "UPDATE penduduk SET
        no_kk='$_POST[no_kk]',
        nama='$_POST[nama]',
        jk='$_POST[jk]',
        tempat_lahir='$_POST[tempat_lahir]',
        tanggal_lahir='$_POST[tanggal_lahir]',
        alamat='$_POST[alamat]',
        pekerjaan='$_POST[pekerjaan]'
        WHERE nik='$nik'
    ");

    header("Location: penduduk.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Penduduk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">
    <h1>Edit Data Penduduk</h1>

    <form method="POST">

        <input type="text" value="<?php echo $d['nik']; ?>" readonly><br><br>

        <input type="text" name="no_kk" value="<?php echo $d['no_kk']; ?>"><br><br>

        <input type="text" name="nama" value="<?php echo $d['nama']; ?>" required><br><br>

        <input type="text" name="jk" value="<?php echo $d['jk']; ?>"><br><br>

        <input type="text" name="tempat_lahir" value="<?php echo $d['tempat_lahir']; ?>"><br><br>

        <input type="date" name="tanggal_lahir" value="<?php echo $d['tanggal_lahir']; ?>"><br><br>

        <input type="text" name="alamat" value="<?php echo $d['alamat']; ?>"><br><br>

        <input type="text" name="pekerjaan" value="<?php echo $d['pekerjaan']; ?>"><br><br>

        <button type="submit" name="update">Update</button>
        <a href="penduduk.php">Kembali</a>

    </form>
</div>

</body>
</html>
<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM pengaduan WHERE id_pengaduan='$id'");
$d = mysqli_fetch_array($data);

if (isset($_POST['update'])) {

    mysqli_query($conn, "UPDATE pengaduan SET
        nik='$_POST[nik]',
        isi_pengaduan='$_POST[isi_pengaduan]',
        tanggal='$_POST[tanggal]',
        status='$_POST[status]'
        WHERE id_pengaduan='$id'
    ");

    header("Location: pengaduan.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pengaduan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">
    <h1>Edit Data Pengaduan</h1>

    <form method="POST">

        <input type="text" name="nik" value="<?php echo $d['nik']; ?>" required><br><br>

        <input type="text" name="isi_pengaduan" value="<?php echo $d['isi_pengaduan']; ?>" required><br><br>

        <input type="date" name="tanggal" value="<?php echo $d['tanggal']; ?>" required><br><br>

        <input type="text" name="status" value="<?php echo $d['status']; ?>"><br><br>

        <button type="submit" name="update">Update</button>
        <a href="pengaduan.php">Kembali</a>

    </form>
</div>

</body>
</html>
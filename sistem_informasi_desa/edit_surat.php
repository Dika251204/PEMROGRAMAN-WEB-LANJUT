<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM surat WHERE id_surat='$id'");
$d = mysqli_fetch_array($data);

if (isset($_POST['update'])) {

    mysqli_query($conn, "UPDATE surat SET
        nik='$_POST[nik]',
        jenis_surat='$_POST[jenis_surat]',
        tanggal_pengajuan='$_POST[tanggal_pengajuan]',
        status='$_POST[status]'
        WHERE id_surat='$id'
    ");

    header("Location: surat.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Surat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">
    <h1>Edit Data Surat</h1>

    <form method="POST">

        <input type="text" name="nik" value="<?php echo $d['nik']; ?>" required><br><br>

        <input type="text" name="jenis_surat" value="<?php echo $d['jenis_surat']; ?>" required><br><br>

        <input type="date" name="tanggal_pengajuan" value="<?php echo $d['tanggal_pengajuan']; ?>" required><br><br>

        <input type="text" name="status" value="<?php echo $d['status']; ?>"><br><br>

        <button type="submit" name="update">Update</button>
        <a href="surat.php">Kembali</a>

    </form>
</div>

</body>
</html>
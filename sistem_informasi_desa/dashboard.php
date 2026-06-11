<?php
session_start();
include 'koneksi.php';

// Proteksi Keamanan: Jika belum login ATAU yang login bukan admin, tolak akses
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$penduduk = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM penduduk"));
$surat = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM surat"));
$pengaduan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pengaduan"));
$berita = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM berita"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard" style="width: 700px;"> <h1>Dashboard Admin</h1>
    <p>Selamat datang Admin: <b><?php echo $_SESSION['username']; ?></b></p>

    <div class="card-box" style="display: flex; justify-content: center; gap: 10px; margin-bottom: 20px;">
        <div class="card" style="background: #f1f1f1; padding: 15px; border-radius: 6px; min-width: 100px;">Penduduk <br><b><?php echo $penduduk; ?></b></div>
        <div class="card" style="background: #f1f1f1; padding: 15px; border-radius: 6px; min-width: 100px;">Surat <br><b><?php echo $surat; ?></b></div>
        <div class="card" style="background: #f1f1f1; padding: 15px; border-radius: 6px; min-width: 100px;">Pengaduan <br><b><?php echo $pengaduan; ?></b></div>
        <div class="card" style="background: #f1f1f1; padding: 15px; border-radius: 6px; min-width: 100px;">Berita <br><b><?php echo $berita; ?></b></div>
    </div>

    <br>

    <a href="penduduk.php">Data Penduduk</a>
    <a href="surat.php">Data Surat</a>
    <a href="pengaduan.php">Data Pengaduan</a>
    <a href="berita.php">Data Berita</a>
    <a href="logout.php" style="background: #e74c3c;">Logout</a>

</div>

</body>
</html>
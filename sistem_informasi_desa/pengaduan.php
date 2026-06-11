<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}

$data = mysqli_query($conn, "SELECT * FROM pengaduan");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pengaduan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">
    <h1>Data Pengaduan</h1>

    <a href="tambah_pengaduan.php">Tambah Pengaduan</a>
    <a href="dashboard.php">Kembali</a>

    <br><br>

    <table border="1" width="100%" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>NIK</th>
            <th>Isi Pengaduan</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php while($d=mysqli_fetch_array($data)) { ?>
        <tr>
            <td><?php echo $d['id_pengaduan']; ?></td>
            <td><?php echo $d['nik']; ?></td>
            <td><?php echo $d['isi_pengaduan']; ?></td>
            <td><?php echo $d['tanggal']; ?></td>
            <td><?php echo $d['status']; ?></td>
            <td>
                <a href="edit_pengaduan.php?id=<?php echo $d['id_pengaduan']; ?>">Edit</a>
                <a href="hapus_pengaduan.php?id=<?php echo $d['id_pengaduan']; ?>" onclick="return confirm('Yakin hapus data?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>
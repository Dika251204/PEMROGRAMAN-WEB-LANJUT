<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}

$data = mysqli_query($conn, "SELECT * FROM surat");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Surat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">
    <h1>Data Surat</h1>

    <a href="tambah_surat.php">Tambah Surat</a>
    <a href="dashboard.php">Kembali</a>

    <br><br>

<table border="1" width="100%" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>NIK</th>
        <th>Jenis Surat</th>
        <th>Tanggal</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    <?php while($d=mysqli_fetch_array($data)) { ?>
    <tr>
        <td><?php echo $d['id_surat']; ?></td>
        <td><?php echo $d['nik']; ?></td>
        <td><?php echo $d['jenis_surat']; ?></td>
        <td><?php echo $d['tanggal_pengajuan']; ?></td>
        <td><?php echo $d['status']; ?></td>
        <td>
            <a href="edit_surat.php?id=<?php echo $d['id_surat']; ?>">Edit</a>
            <a href="hapus_surat.php?id=<?php echo $d['id_surat']; ?>" onclick="return confirm('Yakin hapus data?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
    
</table>

</div>

</body>
</html>
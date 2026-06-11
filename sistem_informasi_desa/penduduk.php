<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}

$data = mysqli_query($conn, "SELECT * FROM penduduk");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Penduduk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">
    <h1>Data Penduduk</h1>

    <a href="tambah_penduduk.php">Tambah Data</a>
    <a href="dashboard.php">Kembali</a>

    <br><br>

    <table border="1" width="100%" cellpadding="10">
        <tr>
            <th>NIK</th>
            <th>Nama</th>
            <th>JK</th>
            <th>Pekerjaan</th>
            <th>Aksi</th>
        </tr>

        <?php while($d = mysqli_fetch_array($data)) { ?>
        <tr>
            <td><?php echo $d['nik']; ?></td>
            <td><?php echo $d['nama']; ?></td>
            <td><?php echo $d['jk']; ?></td>
            <td><?php echo $d['pekerjaan']; ?></td>
            <td>
                <a href="edit_penduduk.php?nik=<?php echo $d['nik']; ?>">Edit</a>
                <a href="hapus_penduduk.php?nik=<?php echo $d['nik']; ?>">Hapus</a>
            </td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>
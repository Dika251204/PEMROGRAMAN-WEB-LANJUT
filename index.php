<?php include 'koneksi.php'; ?>
<html>
<head>
    <title>Tabel Data mahasiswa uin mataram</title>

    <link rel="stylesheet" href="jquery.dataTables.min.css">
    <script src="jquery-3.7.0.min.js"></script>
    <script src="jquery.dataTables.min.js"></script>

</head>
<body>

    <h2>Data Mahasiswa uin mataram nihh </h2>

    <a href="tambah.php">+ Tambah Data</a><br><br>

    <table border="1" id="table1">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>

<?php
$no = 1;
$data = $conn->query("SELECT * FROM mahasiswa");

while ($row = $data->fetch_assoc()) {
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['nama'] ?></td>
    <td><?= $row['nim'] ?></td>
    <td><?= $row['jurusan'] ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
        <a href="hapus.php?id=<?= $row['id'] ?>">Hapus</a>
    </td>
</tr>
<?php } ?>

    </tbody>
    </table>

    <script>
        $(document).ready(function () {
            $('#table1').DataTable();
        });
    </script>

</body>
</html>
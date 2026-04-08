<?php
include 'koneksi.php';
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id='$id'");
}
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $jurusan = $_POST['jurusan'];

    mysqli_query($conn, "INSERT INTO mahasiswa VALUES (NULL,'$nama','$nim','$jurusan')");
}
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $jurusan = $_POST['jurusan'];

    mysqli_query($conn, "UPDATE mahasiswa SET 
        nama='$nama',
        nim='$nim',
        jurusan='$jurusan'
        WHERE id='$id'");
}
$edit = false;
if (isset($_GET['edit'])) {
    $edit = true;
    $id = $_GET['edit'];
    $dataEdit = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'");
    $row = mysqli_fetch_assoc($dataEdit);
}
?>
<html>

<head>
    <title>Tabel Data mahasiswa uin mataram</title>

    <link rel="stylesheet" href="jquery.dataTables.min.css">
    <script src="jquery-3.7.0.min.js"></script>
    <script src="jquery.dataTables.min.js"></script>
</head>

<body>

    <h2>Data Mahasiswa TI uin mataram</h2>

    <?php if ($edit) { ?>
        <h3>Edit Data</h3>
        <form method="POST">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

            Nama : <input type="text" name="nama" value="<?php echo $row['nama']; ?>"><br><br>
            NIM : <input type="text" name="nim" value="<?php echo $row['nim']; ?>"><br><br>
            Jurusan : <input type="text" name="jurusan" value="<?php echo $row['jurusan']; ?>"><br><br>

            <button type="submit" name="update">Update</button>
            <a href="index.php">Batal</a>
        </form>

    <?php } else { ?>
        <h3>Tambah Data mahasiswa bossku</h3>
        <form method="POST">
            Nama : <input type="text" name="nama"><br><br>
            NIM : <input type="text" name="nim"><br><br>
            Jurusan : <input type="text" name="jurusan"><br><br>

            <button type="submit" name="simpan">Simpan</button>
        </form>
    <?php } ?>

    <br>
    <hr><br>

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
            $ambil = mysqli_query($conn, "SELECT * FROM mahasiswa");

            while ($data = mysqli_fetch_assoc($ambil)) {
            ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $data['nama']; ?></td>
                    <td><?php echo $data['nim']; ?></td>
                    <td><?php echo $data['jurusan']; ?></td>
                    <td>
                        <a href="index.php?edit=<?php echo $data['id']; ?>">Edit</a> |
                        <a href="index.php?hapus=<?php echo $data['id']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
            <?php } ?>

        </tbody>
    </table>

    <script>
        $(document).ready(function() {
            $('#table1').DataTable();
        });
    </script>

</body>

</html>
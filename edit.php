<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM mahasiswa WHERE id=$id");
$row = $data->fetch_assoc();
?>

<h2>Edit Data</h2>

<form method="POST">
    Nama: <input type="text" name="nama" value="<?= $row['nama'] ?>"><br><br>
    NIM: <input type="text" name="nim" value="<?= $row['nim'] ?>"><br><br>
    Jurusan: <input type="text" name="jurusan" value="<?= $row['jurusan'] ?>"><br><br>
    <button type="submit" name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {
    $conn->query("UPDATE mahasiswa SET
        nama='$_POST[nama]',
        nim='$_POST[nim]',
        jurusan='$_POST[jurusan]'
        WHERE id=$id");

    header("Location: index.php");
}
?>
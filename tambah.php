<?php include 'koneksi.php'; ?>

<h2>Tambah Data</h2>

<form method="POST">
    Nama: <input type="text" name="nama"><br><br>
    NIM: <input type="text" name="nim"><br><br>
    Jurusan: <input type="text" name="jurusan"><br><br>
    <button type="submit" name="simpan">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {
    $conn->query("INSERT INTO mahasiswa (nama, nim, jurusan)
                  VALUES ('$_POST[nama]', '$_POST[nim]', '$_POST[jurusan]')");
    header("Location: index.php");
}
?>
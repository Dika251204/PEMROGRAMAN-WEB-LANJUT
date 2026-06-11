<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}

$nik = $_GET['nik'];

mysqli_query($conn, "DELETE FROM penduduk WHERE nik='$nik'");

header("Location: penduduk.php");
?>
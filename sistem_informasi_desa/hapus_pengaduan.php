<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM pengaduan WHERE id_pengaduan='$id'");

header("Location: pengaduan.php");
?>
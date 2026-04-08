<?php
$conn = new mysqli("localhost", "root", "", "dik_mahasiswa");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
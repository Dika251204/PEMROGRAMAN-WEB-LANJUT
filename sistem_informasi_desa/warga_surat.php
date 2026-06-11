<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'warga') {
    header("Location: index.php");
    exit();
}

$nik_warga = $_SESSION['nik'];

// Proses Pengajuan Surat Baru
if (isset($_POST['ajukan_surat'])) {
    $jenis_surat = $_POST['jenis_surat'];
    $tanggal_pengajuan = date('Y-m-d');
    $status = "Diproses Admin";

    mysqli_query($conn, "INSERT INTO surat (nik, jenis_surat, tanggal_pengajuan, status) VALUES ('$nik_warga', '$jenis_surat', '$tanggal_pengajuan', '$status')");
    header("Location: warga_surat.php");
    exit();
}

// Ambil riwayat surat milik warga yang bersangkutan
$data = mysqli_query($conn, "SELECT * FROM surat WHERE nik='$nik_warga' ORDER BY id_surat DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Permohonan Surat Warga</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard" style="width: 700px;">
    <h1>Layanan Surat Mandiri</h1>
    <a href="dashboard_warga.php">Kembali ke Dashboard</a>
    
    <br><br>

    <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; text-align: left; margin-bottom: 20px;">
        <h3 style="margin-top:0;">Ajukan Permohonan Surat:</h3>
        <form method="POST">
            <input type="text" name="jenis_surat" placeholder="Contoh: Surat Keterangan Tidak Mampu / Domisili" style="width:96%; padding:10px; border-radius:6px; border:1px solid #ccc;" required><br><br>
            <button type="submit" name="ajukan_surat" style="padding: 10px 20px; background: #2ecc71; color: white; border: none; border-radius: 6px; cursor: pointer;">Ajukan Surat</button>
        </form>
    </div>

    <h3>Status Pengajuan Surat Anda:</h3>
    <table border="1" width="100%" cellpadding="10" style="border-collapse: collapse;">
        <tr style="background: #3498db; color: white;">
            <th>Tanggal Pengajuan</th>
            <th>Jenis Surat</th>
            <th>Status Dokumen</th>
        </tr>
        <?php if(mysqli_num_rows($data) == 0) { ?>
            <tr><td colspan="3">Belum ada riwayat pengajuan surat.</td></tr>
        <?php } ?>
        <?php while($d = mysqli_fetch_array($data)) { ?>
        <tr>
            <td><?php echo $d['tanggal_pengajuan']; ?></td>
            <td><?php echo $d['jenis_surat']; ?></td>
            <td><b><?php echo $d['status']; ?></b></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
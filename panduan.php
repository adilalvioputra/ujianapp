<?php
session_start();
require 'koneksi.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
    header('Location: index.php'); 
    exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Panduan Ujian - SMKN 2 Padang</title>
<link rel="stylesheet" href="assets/style.css">
<style>
.container {
    max-width: 800px;
    margin: auto;
    background: #fff;
    padding: 20px;
    border-radius: 10px;
}
h2 {
    text-align: center;
    margin-bottom: 20px;
}
ol {
    line-height: 1.8;
}
</style>
</head>
<body>
<?php include 'inc_topbar.php'; ?>

<div class="container">
    <h2>Panduan Ujian - SMKN 2 Padang</h2>
    <p><strong>Pelaksanaan ujian dilakukan secara online melalui sistem ini. Mohon ikuti panduan berikut:</strong></p>
    
    <ol>
        <li>Login ke sistem menggunakan akun siswa yang sudah diberikan.</li>
        <li>Pilih menu <strong>Mulai Ujian</strong> pada dashboard siswa.</li>
        <li>Baca petunjuk soal dengan teliti sebelum mengerjakan.</li>
        <li>Gunakan waktu ujian seefisien mungkin.</li>
        <li>Pastikan koneksi internet stabil selama ujian berlangsung.</li>
        <li>Jangan menutup halaman ujian sebelum menekan tombol <strong>Selesai</strong>.</li>
        <li>Jika terjadi kendala teknis, segera hubungi guru pengawas atau admin.</li>
    </ol>

    <p style="text-align:center; margin-top:20px;">
        <em>Selamat mengerjakan dan tetap semangat!</em>
    </p>
</div>

</body>
</html>
<?php
session_start();
require 'koneksi.php';

// Cek login & role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guru') {
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Profil Sekolah</title>
<link rel="stylesheet" href="assets/style.css">
<style>
    .container {
        max-width: 800px;
        margin: 20px auto;
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        color: #333;
    }
    .profil-item {
        margin-bottom: 10px;
    }
    .label {
        font-weight: bold;
        color: #555;
    }
</style>
</head>
<body>
<?php include 'inc_topbar.php'; ?>
<div class="container">
    <h2>Profil Sekolah</h2>
    <div class="profil-item"><span class="label">Nama Sekolah:</span> SMKN 2 Padang</div>
    <div class="profil-item"><span class="label">Alamat:</span> Jl. Dr. Soetomo, Padang, Sumatera Barat</div>
    <div class="profil-item"><span class="label">Akreditasi:</span> A</div>
    <div class="profil-item"><span class="label">Email:</span> info@smkn2padang.sch.id</div>
    <div class="profil-item"><span class="label">Telepon:</span> (0751) 123456</div>
    <div class="profil-item"><span class="label">Website:</span> <a href="https://smkn2padang.sch.id" target="_blank">smkn2padang.sch.id</a></div>
</div>
</body>
</html>
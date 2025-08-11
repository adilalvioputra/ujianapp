<?php
session_start();
require 'koneksi.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
    header('Location: index.php'); exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Dashboard Siswa</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f2f2f2;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 600px;
      margin: 50px auto;
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      margin-bottom: 10px;
    }

    p {
      text-align: center;
      margin-bottom: 30px;
      font-size: 16px;
    }

    .menu {
      display: flex;
      flex-direction: column;
      gap: 15px;
      margin-top: 20px;
    }

    .menu a {
      display: block;
      background: #007bff;
      color: white;
      padding: 12px;
      text-align: center;
      border-radius: 5px;
      text-decoration: none;
      transition: background 0.2s;
    }

    .menu a:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>
<?php include 'inc_topbar.php'; ?>
<div class="container">
  <h2>Dashboard Siswa</h2>
  <p>Selamat datang, <strong><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></strong></p>

  <div class="menu">
    <a href="mulai_ujian.php">Mulai Ujian</a>
    <a href="hasil_saya.php">Hasil Saya</a>
    <a href="panduan.php">Panduan Ujian</a>
    <a href="logout.php">Logout</a>
  </div>
</div>
</body>
</html>

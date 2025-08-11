<?php
session_start();
require 'koneksi.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guru') {
    header('Location: index.php'); exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Dashboard Guru</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f0f0f0;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 600px;
      margin: 50px auto;
      background: #ffffff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      margin-bottom: 10px;
      color: #333;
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
      background: #28a745;
      color: white;
      padding: 12px;
      border-radius: 5px;
      text-align: center;
      text-decoration: none;
      font-weight: bold;
      transition: background 0.2s;
    }

    .menu a:hover {
      background: #218838;
    }
  </style>
</head>
<body>
<?php include 'inc_topbar.php'; ?>
<div class="container">
  <h2>Dashboard Guru</h2>
  <p>Selamat datang, <strong><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></strong></p>

  <div class="menu">
    <a href="kelola_soal.php">Kelola Soal</a>
    <a href="daftar_hasil.php">Daftar Hasil</a>
    <a href="profil_sekolah.php">Profil Sekolah</a>
    <a href="logout.php">Logout</a>
  </div>
</div>
</body>
</html>

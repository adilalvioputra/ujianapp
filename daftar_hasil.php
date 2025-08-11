<?php
session_start();
require 'koneksi.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guru') {
    header('Location: index.php'); exit;
}
$res = mysqli_query($conn, "SELECT h.id, u.username, u.nama_lengkap, h.nilai, h.tanggal_ujian FROM hasil_ujian h JOIN user u ON u.id = h.id_user ORDER BY h.tanggal_ujian DESC");
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Daftar Hasil</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<?php include 'inc_topbar.php'; ?>
<div class="container">
  <h2>Daftar Hasil Ujian</h2>
  <table class="table">
    <thead><tr><th>#</th><th>User</th><th>Nama</th><th>Skor (%)</th><th>Tanggal</th></tr></thead>
    <tbody>
      <?php $no=1; while ($r = mysqli_fetch_assoc($res)): ?>
        <tr>
          <td><?=$no++?></td>
          <td><?=htmlspecialchars($r['username'])?></td>
          <td><?=htmlspecialchars($r['nama_lengkap'])?></td>
          <td><?=htmlspecialchars($r['nilai'])?></td>
          <td><?=htmlspecialchars($r['tanggal_ujian'])?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
  <p><a class="btn" href="dashboard_guru.php">Kembali</a></p>
</div>
</body>
</html>

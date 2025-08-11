<?php
session_start();
require 'koneksi.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
    header('Location: index.php'); exit;
}
$uid = (int)$_SESSION['user_id'];
$res = mysqli_prepare($conn, "SELECT id, nilai, tanggal_ujian FROM hasil_ujian WHERE id_user = ? ORDER BY tanggal_ujian DESC");
mysqli_stmt_bind_param($res, 'i', $uid);
mysqli_stmt_execute($res);
$result = mysqli_stmt_get_result($res);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Hasil Saya</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'inc_topbar.php'; ?>
<div class="container">
  <h2>Hasil Ujian Saya</h2>
  <table class="table">
    <thead><tr><th>#</th><th>Skor (%)</th><th>Tanggal</th></tr></thead>
    <tbody>
      <?php $no=1; while ($r = mysqli_fetch_assoc($result)): ?>
        <tr><td><?=$no++?></td><td><?=htmlspecialchars($r['nilai'])?></td><td><?=htmlspecialchars($r['tanggal_ujian'])?></td></tr>
      <?php endwhile; ?>
    </tbody>
  </table>
  <p><a class="btn" href="dashboard_siswa.php">Kembali</a></p>
</div>
</body>
</html>

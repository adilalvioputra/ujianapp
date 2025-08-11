<?php
session_start();
require 'koneksi.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guru') {
    header('Location: index.php'); exit;
}

// Tambah soal
if (isset($_POST['tambah'])) {
    $pert = trim($_POST['pertanyaan'] ?? '');
    $a = trim($_POST['a'] ?? '');
    $b = trim($_POST['b'] ?? '');
    $c = trim($_POST['c'] ?? '');
    $d = trim($_POST['d'] ?? '');
    $k = strtoupper(trim($_POST['kunci'] ?? ''));

    if ($pert !== '' && $a !== '' && $b !== '' && in_array($k, ['A','B','C','D'])) {
        $stmt = mysqli_prepare($conn, "INSERT INTO soal (pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, jawaban_benar) VALUES (?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, 'ssssss', $pert, $a, $b, $c, $d, $k);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header('Location: kelola_soal.php');
        exit;
    } else {
        $err = "Isi data soal & kunci dengan benar.";
    }
}

// Hapus soal
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $stmt = mysqli_prepare($conn, "DELETE FROM soal WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header('Location: kelola_soal.php');
    exit;
}

// Ambil semua soal
$res = mysqli_query($conn, "SELECT * FROM soal ORDER BY id ASC");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Kelola Soal</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'inc_topbar.php'; ?>
<div class="container">
  <h2>Kelola Soal</h2>
  <?php if (!empty($err)) echo "<p class='error'>".htmlspecialchars($err)."</p>"; ?>
  <div class="card">
    <h3>Tambah Soal</h3>
    <form method="post">
      <label>Pertanyaan</label>
      <textarea name="pertanyaan" required></textarea>
      <label>Opsi A</label><input name="a" required>
      <label>Opsi B</label><input name="b" required>
      <label>Opsi C</label><input name="c">
      <label>Opsi D</label><input name="d">
      <label>Kunci (A/B/C/D)</label><input name="kunci" required>
      <button name="tambah" class="btn">Tambah Soal</button>
    </form>
  </div>

  <h3>Daftar Soal</h3>
  <table class="table">
    <thead><tr><th>#</th><th>Soal</th><th>Kunci</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($res)): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= nl2br(htmlspecialchars(substr($row['pertanyaan'],0,200))) ?></td>
          <td><?= htmlspecialchars($row['jawaban_benar']) ?></td>
          <td>
            <a href="edit_soal.php?id=<?= $row['id'] ?>">Edit</a> |
            <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Hapus soal?')">Hapus</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>

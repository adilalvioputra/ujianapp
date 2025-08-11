<?php
// edit_soal.php
session_start();
require 'koneksi.php';

// pastikan hanya guru yang boleh akses
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guru') {
    header('Location: index.php');
    exit;
}

// ambil id soal dari GET
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: kelola_soal.php');
    exit;
}

// ambil data soal
$stmt = mysqli_prepare($conn, "SELECT id, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, jawaban_benar FROM soal WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$soal = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$soal) {
    // soal tidak ditemukan
    header('Location: kelola_soal.php');
    exit;
}

$err = '';
$success = '';

// proses update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $pertanyaan = trim($_POST['pertanyaan'] ?? '');
    $a = trim($_POST['a'] ?? '');
    $b = trim($_POST['b'] ?? '');
    $c = trim($_POST['c'] ?? '');
    $d = trim($_POST['d'] ?? '');
    $kunci = strtoupper(trim($_POST['kunci'] ?? ''));

    // validasi sederhana
    if ($pertanyaan === '' || $a === '' || $b === '' || !in_array($kunci, ['A','B','C','D'])) {
        $err = "Isilah pertanyaan, opsi A/B, dan kunci jawaban (A/B/C/D).";
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE soal SET pertanyaan = ?, opsi_a = ?, opsi_b = ?, opsi_c = ?, opsi_d = ?, jawaban_benar = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'ssssssi', $pertanyaan, $a, $b, $c, $d, $kunci, $id);
        if (mysqli_stmt_execute($stmt)) {
            $success = "Soal berhasil diperbarui.";
            // refresh data soal untuk menampilkan perubahan
            $soal['pertanyaan'] = $pertanyaan;
            $soal['opsi_a'] = $a;
            $soal['opsi_b'] = $b;
            $soal['opsi_c'] = $c;
            $soal['opsi_d'] = $d;
            $soal['jawaban_benar'] = $kunci;
        } else {
            $err = "Gagal memperbarui soal. Coba lagi.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Edit Soal - Kelola Soal</title>
<link rel="stylesheet" href="assets/style.css">
<style>
.container { max-width: 900px; margin: 20px auto; padding: 12px; }
form label{display:block;margin-top:8px}
textarea{min-height:120px}
.actions{margin-top:12px}
.msg-err{color:#c0392b}
.msg-ok{color:#16a085}
</style>
</head>
<body>
<?php if (file_exists('inc_topbar.php')) include 'inc_topbar.php'; ?>
<div class="container">
  <h2>Edit Soal (ID: <?= htmlspecialchars($soal['id']) ?>)</h2>

  <?php if ($err): ?><p class="msg-err"><?= htmlspecialchars($err) ?></p><?php endif; ?>
  <?php if ($success): ?><p class="msg-ok"><?= htmlspecialchars($success) ?></p><?php endif; ?>

  <form method="post">
    <label>Pertanyaan</label>
    <textarea name="pertanyaan" required><?= htmlspecialchars($soal['pertanyaan']) ?></textarea>

    <label>Opsi A</label>
    <input type="text" name="a" value="<?= htmlspecialchars($soal['opsi_a']) ?>" required>

    <label>Opsi B</label>
    <input type="text" name="b" value="<?= htmlspecialchars($soal['opsi_b']) ?>" required>

    <label>Opsi C</label>
    <input type="text" name="c" value="<?= htmlspecialchars($soal['opsi_c']) ?>">

    <label>Opsi D</label>
    <input type="text" name="d" value="<?= htmlspecialchars($soal['opsi_d']) ?>">

    <label>Kunci Jawaban (A/B/C/D)</label>
    <input type="text" name="kunci" maxlength="1" value="<?= htmlspecialchars($soal['jawaban_benar']) ?>" required>

    <div class="actions">
      <button class="btn" type="submit" name="update">Simpan Perubahan</button>
      <a class="btn btn-secondary" href="kelola_soal.php">Kembali</a>
      <a class="btn btn-danger" href="kelola_soal.php?hapus=<?= $soal['id'] ?>" onclick="return confirm('Hapus soal ini?')">Hapus Soal</a>
    </div>
  </form>
</div>
</body>
</html>

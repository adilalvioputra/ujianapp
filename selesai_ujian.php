<?php
session_start();
require 'koneksi.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
    header('Location: index.php'); exit;
}
$user_id = (int)$_SESSION['user_id'];

if (!isset($_SESSION['exam_questions'])) {
    header('Location: dashboard_siswa.php'); exit;
}
$questions = $_SESSION['exam_questions'];
$answers = $_SESSION['exam_answers'] ?? [];

$total = count($questions);
$correct = 0;
foreach ($questions as $qid) {
    // ambil kunci
    $stmt = mysqli_prepare($conn, "SELECT jawaban_benar FROM soal WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $qid);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $key);
    if (mysqli_stmt_fetch($stmt)) {
        $given = strtoupper($answers[$qid] ?? '');
        if ($given !== '' && $given === strtoupper($key)) $correct++;
    }
    mysqli_stmt_close($stmt);
}
$score = $total ? round(($correct / $total) * 100) : 0;

// simpan ke tabel hasil_ujian (kolom: id_user, nilai, tanggal_ujian)
$stmt = mysqli_prepare($conn, "INSERT INTO hasil_ujian (id_user, nilai, tanggal_ujian) VALUES (?, ?, NOW())");
mysqli_stmt_bind_param($stmt, 'ii', $user_id, $score);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

// hapus session exam
unset($_SESSION['exam_questions'], $_SESSION['exam_answers'], $_SESSION['exam_flag'], $_SESSION['exam_start'], $_SESSION['exam_duration']);

// tampilkan hasil
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Hasil Ujian</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
  <h2>Ujian Selesai</h2>
  <p>Total soal: <?= $total ?></p>
  <p>Benar: <?= $correct ?></p>
  <p>Skor: <?= $score ?>%</p>
  <p><a class="btn" href="dashboard_siswa.php">Kembali ke Dashboard</a> <a class="btn" href="hasil_saya.php">Lihat Riwayat</a></p>
</div>
</body>
</html>

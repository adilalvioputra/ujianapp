<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
    header('Location: index.php'); exit;
}

$nama_user = $_SESSION['nama_lengkap'] ?? 'Siswa';

// Ambil 10 soal acak
if (!isset($_SESSION['exam_questions'])) {
    $q = mysqli_query($conn, "SELECT id FROM soal ORDER BY RAND() LIMIT 10");
    $ids = [];
    while ($r = mysqli_fetch_assoc($q)) $ids[] = (int)$r['id'];
    if (count($ids) === 0) die("Tidak ada soal. Hubungi guru.");
    
    $_SESSION['exam_questions'] = $ids;
    $_SESSION['exam_answers'] = [];
    $_SESSION['exam_flag'] = [];
    $_SESSION['exam_start'] = time();
    $_SESSION['exam_duration'] = 10 * 60; // 10 menit
}

$elapsed = time() - $_SESSION['exam_start'];
$left = $_SESSION['exam_duration'] - $elapsed;
if ($left <= 0) {
    header('Location: selesai_ujian.php'); exit;
}

$questions = $_SESSION['exam_questions'];
$total = count($questions);

$idx = isset($_GET['q']) ? max(1, intval($_GET['q'])) : 1;
if ($idx > $total) $idx = $total;
$curr_qid = $questions[$idx - 1];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $posted_qid = intval($_POST['qid'] ?? 0);
    $answer = isset($_POST['answer']) ? strtoupper(trim($_POST['answer'])) : '';
    $flag = isset($_POST['flag']) && $_POST['flag'] == '1';

    if ($posted_qid) {
        if ($answer !== '') $_SESSION['exam_answers'][$posted_qid] = $answer;
        else unset($_SESSION['exam_answers'][$posted_qid]);

        if ($flag) $_SESSION['exam_flag'][$posted_qid] = true;
        else unset($_SESSION['exam_flag'][$posted_qid]);
    }

    if (isset($_POST['prev'])) $idx = max(1, $idx - 1);
    elseif (isset($_POST['next'])) $idx = min($total, $idx + 1);
    elseif (isset($_POST['finish'])) {
        header('Location: selesai_ujian.php'); exit;
    }

    header('Location: mulai_ujian.php?q=' . $idx);
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM soal WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 'i', $curr_qid);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$soal = mysqli_fetch_assoc($res);

$selected = $_SESSION['exam_answers'][$curr_qid] ?? '';
$flagged = !empty($_SESSION['exam_flag'][$curr_qid]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Soal <?= $idx ?></title>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0; padding: 0;
        background: #f2f2f2;
    }
    .topbar {
        background: #333;
        color: #fff;
        padding: 10px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .container {
        max-width: 800px;
        margin: 20px auto;
        background: #fff;
        padding: 20px;
        border-radius: 6px;
        box-shadow: 0 0 10px #ccc;
    }
    .question {
        margin-bottom: 20px;
    }
    label {
        display: block;
        margin: 10px 0;
    }
    .nav {
        margin-top: 20px;
        display: flex;
        gap: 10px;
    }
    .nav button {
        padding: 10px 15px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }
    .btn-primary { background: #007bff; color: #fff; }
    .btn-danger { background: #dc3545; color: #fff; }
    .btn { background: #6c757d; color: #fff; }

    .number-nav {
        margin-top: 30px;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .number-nav a {
        display: inline-block;
        width: 35px;
        height: 35px;
        line-height: 35px;
        text-align: center;
        border-radius: 50%;
        background: #ddd;
        color: #000;
        text-decoration: none;
        font-weight: bold;
    }
    .number-nav a.answered {
        background: #28a745; color: #fff;
    }
    .number-nav a.flagged {
        background: #ffc107; color: #000;
    }
    .number-nav a.current {
        border: 2px solid #007bff;
    }
</style>
</head>
<body>

<div class="topbar">
    <div><strong>Ujian Online</strong></div>
    <div>Nama: <?= htmlspecialchars($nama_user) ?></div>
    <div>Sisa waktu: <span id="timer">--:--</span></div>
</div>

<div class="container">
    <h2>Soal <?= $idx ?> dari <?= $total ?></h2>
    <div class="question"><?= nl2br(htmlspecialchars($soal['pertanyaan'])) ?></div>

    <form method="post">
        <input type="hidden" name="qid" value="<?= $curr_qid ?>">
        <?php
        $opts = ['A'=>'opsi_a','B'=>'opsi_b','C'=>'opsi_c','D'=>'opsi_d'];
        foreach ($opts as $key=>$col):
        ?>
            <label><input type="radio" name="answer" value="<?= $key ?>" <?= $selected === $key ? 'checked' : '' ?>> <?= htmlspecialchars($soal[$col]) ?></label>
        <?php endforeach; ?>

        <label><input type="checkbox" name="flag" value="1" <?= $flagged ? 'checked' : '' ?>> Ragu-ragu</label>

        <div class="nav">
            <?php if ($idx > 1): ?>
                <button name="prev" class="btn">Sebelumnya</button>
            <?php endif; ?>
            <?php if ($idx < $total): ?>
                <button name="next" class="btn btn-primary">Selanjutnya</button>
            <?php else: ?>
                <button name="finish" class="btn btn-danger">Selesai & Kirim</button>
            <?php endif; ?>
        </div>
    </form>

    <div class="number-nav">
        <?php foreach ($questions as $i => $qid): 
            $num = $i+1;
            $cls = '';
            if (isset($_SESSION['exam_answers'][$qid])) $cls .= 'answered ';
            if (!empty($_SESSION['exam_flag'][$qid])) $cls .= 'flagged ';
            if ($num === $idx) $cls .= 'current';
        ?>
            <a class="<?= trim($cls) ?>" href="?q=<?= $num ?>"><?= $num ?></a>
        <?php endforeach; ?>
    </div>

    <form method="post" onsubmit="return confirm('Yakin ingin mengakhiri ujian?')">
        <button name="finish" class="btn btn-danger" style="margin-top:20px; width:100%;">Kirim & Selesai</button>
    </form>
</div>

<script>
let left = <?= $left ?>;
function tick() {
    if (left <= 0) {
        location.href = 'selesai_ujian.php';
        return;
    }
    let m = Math.floor(left / 60), s = left % 60;
    document.getElementById('timer').innerText = `${m}:${s < 10 ? '0' + s : s}`;
    left--;
    setTimeout(tick, 1000);
}
tick();
</script>

</body>
</html>

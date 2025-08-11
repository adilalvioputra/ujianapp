<?php
session_start();
require 'koneksi.php';

$msg = '';

// REGISTER
if (isset($_POST['register'])) {
    $username = trim($_POST['reg_username'] ?? '');
    $password = trim($_POST['reg_password'] ?? '');
    $role     = ($_POST['reg_role'] === 'guru') ? 'guru' : 'siswa';
    $nama     = trim($_POST['reg_nama'] ?? '');

    if ($username === '' || $password === '' || $nama === '') {
        $msg = "Isi semua field pendaftaran.";
    } else {
        // cek username
        $stmt = mysqli_prepare($conn, "SELECT id FROM user WHERE username = ?");
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $msg = "Username sudah terpakai.";
            mysqli_stmt_close($stmt);
        } else {
            mysqli_stmt_close($stmt);
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = mysqli_prepare($conn, "INSERT INTO user (username,password,role,nama_lengkap) VALUES (?,?,?,?)");
            mysqli_stmt_bind_param($ins, 'ssss', $username, $hash, $role, $nama);
            if (mysqli_stmt_execute($ins)) {
                $msg = "Registrasi berhasil. Silakan login.";
            } else {
                $msg = "Gagal registrasi. Coba lagi.";
            }
            mysqli_stmt_close($ins);
        }
    }
}

// LOGIN
if (isset($_POST['login'])) {
    $username = trim($_POST['log_username'] ?? '');
    $password = trim($_POST['log_password'] ?? '');

    if ($username === '' || $password === '') {
        $msg = "Isi username & password.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, password, role, nama_lengkap FROM user WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $id, $hash, $role, $nama);
        if (mysqli_stmt_fetch($stmt)) {
            if (password_verify($password, $hash)) {
                // sukses login
                $_SESSION['user_id'] = $id;
                $_SESSION['username'] = $username;
                $_SESSION['role'] = $role;
                $_SESSION['nama_lengkap'] = $nama;
                mysqli_stmt_close($stmt);
                // redirect sesuai role
                if ($role === 'guru') header('Location: dashboard_guru.php');
                else header('Location: dashboard_siswa.php');
                exit;
            } else {
                $msg = "Username atau password salah.";
            }
        } else {
            $msg = "Username tidak ditemukan.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Login / Register - Ujian Online SMKN 2 Padang</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="auth-box">
  <h2>Ujian Online — SMKN 2 Padang</h2>
  <?php if ($msg): ?><div class="msg"><?=htmlspecialchars($msg)?></div><?php endif; ?>

  <div class="tabs">
    <button onclick="show('login')" id="tabLogin" class="tab active">Login</button>
    <button onclick="show('reg')" id="tabReg" class="tab">Register</button>
  </div>

  <div id="login" class="form">
    <form method="post" autocomplete="off">
      <label>Username</label>
      <input name="log_username" type="text" required>
      <label>Password</label>
      <input name="log_password" type="password" required>
      <button name="login" class="btn">Login</button>
    </form>
  </div>

  <div id="reg" class="form" style="display:none;">
    <form method="post" autocomplete="off">
      <label>Nama Lengkap</label>
      <input name="reg_nama" type="text" required>
      <label>Username</label>
      <input name="reg_username" type="text" required>
      <label>Password</label>
      <input name="reg_password" type="password" required>
      <label>Role</label>
      <select name="reg_role" required>
        <option value="siswa">Siswa</option>
        <option value="guru">Guru</option>
      </select>
      <button name="register" class="btn">Register</button>
    </form>
  </div>
</div>

<script>
function show(id){
  document.getElementById('login').style.display = id==='login' ? 'block' : 'none';
  document.getElementById('reg').style.display = id==='reg' ? 'block' : 'none';
  document.getElementById('tabLogin').classList.toggle('active', id==='login');
  document.getElementById('tabReg').classList.toggle('active', id==='reg');
}
</script>
</body>
</html>

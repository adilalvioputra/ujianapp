<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "ujian_online_smk2";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>

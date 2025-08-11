<?php
// inc_topbar.php
?>
<div class="topbar">
  <div class="brand">Ujian Online - SMKN 2 Padang</div>
  <div class="user">Hi, <?=htmlspecialchars($_SESSION['nama_lengkap'])?> (<?=htmlspecialchars($_SESSION['role'])?>)</div>
</div>

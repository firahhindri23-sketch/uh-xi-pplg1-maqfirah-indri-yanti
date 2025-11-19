<?php 
include "koneksi.php";
$id = $_GET['nidn'];
$data = mysqli_fetch_array(mysqli_query($koneksi,"SELECT * FROM tbl_fira WHERE nidn='$id'"));
?>
<link rel="stylesheet" href="style.css">

<div class="container">
<h2>Detail Dosen</h2>

<p><b>NIDN:</b> <?= $data['nidn'] ?></p>
<p><b>Nama:</b> <?= $data['nama_dosen'] ?></p>
<p><b>Tanggal Mulai:</b> <?= $data['tgl_mulai_tugas'] ?></p>
<p><b>Pendidikan:</b> <?= $data['jenjang_pendidikan'] ?></p>
<p><b>Bidang Keilmuan:</b> <?= $data['bidang_keilmuan'] ?></p>

<img src="upload/<?= $data['foto_dosen'] ?>" width="200">

<br><br>
<a class="btn" href="index.php">Kembali</a>
</div>

<?php 
include "koneksi.php"; 

// Ambil NIDN dari URL
$nidn = $_GET['nidn'];

// Ambil data dosen berdasarkan NIDN
$query = mysqli_query($koneksi, "SELECT * FROM tbl_fira WHERE nidn='$nidn'");
$data = mysqli_fetch_array($query);
?>

<link rel="stylesheet" href="style.css">

<div class="container">
<h2>Edit Data</h2>

<form method="POST" enctype="multipart/form-data">

    <label>Nama Dosen</label>
    <input type="text" name="nama" value="<?= $data['nama_dosen'] ?>" required>

    <label>Tanggal Mulai Tugas</label>
    <input type="date" name="tgl" value="<?= $data['tgl_mulai_tugas'] ?>">

    <label>Pendidikan</label>
    <select name="pend">
        <option value="S2" <?= ($data['jenjang_pendidikan']=="S2") ? "selected" : "" ?>>S2</option>
        <option value="S3" <?= ($data['jenjang_pendidikan']=="S3") ? "selected" : "" ?>>S3</option>
    </select>

    <label>Bidang Keilmuan</label>
    <input type="text" name="bid" value="<?= $data['bidang_keilmuan'] ?>">

    <button type="submit" name="update">Update</button>
</form>
</div>

<?php
if(isset($_POST['update'])){

    // Ambil data dari form
    $nama = $_POST['nama'];
    $tgl  = $_POST['tgl'];
    $pend = $_POST['pend'];
    $bid  = $_POST['bid'];

    // Query update sudah diperbaiki
    $update = "
        UPDATE tbl_fira SET 
            nama_dosen='$nama',
            tgl_mulai_tugas='$tgl',
            jenjang_pendidikan='$pend',
            bidang_keilmuan='$bid'
        WHERE nidn='$nidn'
    ";

    mysqli_query($koneksi, $update);

    echo "<script>
            alert('Data berhasil diupdate!');
            window.location='index.php';
          </script>";
}
?>
``

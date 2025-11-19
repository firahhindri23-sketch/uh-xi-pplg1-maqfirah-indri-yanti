<?php include "koneksi.php"; ?>
<link rel="stylesheet" href="style.css">

<div class="container">
<h2>Tambah Data Dosen</h2>

<form method="POST" enctype="multipart/form-data">
    <label>NIDN</label>
    <input type="text" name="nidn" required>

    <label>Nama Dosen</label>
    <input type="text" name="nama_dosen" required>

    <label>Tanggal Mulai Tugas</label>
    <input type="date" name="tgl_mulai_tugas" required>

    <label>Jenjang Pendidikan</label>
    <select name="jenjang_pendidikan">
        <option value="S2">S2</option>
        <option value="S3">S3</option>
    </select>

    <label>Bidang Keilmuan</label>
    <input type="text" name="bidang_keilmuan">

    <label>Foto Dosen</label>
    <input type="file" name="foto">

    <button type="submit" name="simpan">Simpan</button>
</form>
</div>

<?php
if(isset($_POST['simpan'])){
    $nidn = $_POST['nidn'];
    $nama = $_POST['nama_dosen'];
    $tgl = $_POST['tgl_mulai_tugas'];
    $pend = $_POST['jenjang_pendidikan'];
    $bid = $_POST['bidang_keilmuan'];

    // Upload foto
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    move_uploaded_file($tmp, "upload/".$foto);

    $sql = "INSERT INTO tbl_fira VALUES
    ('$nidn','$nama','$tgl','$pend','$bid','$foto')";

    mysqli_query($koneksi, $sql);
    echo "<script>alert('Data Tersimpan');window.location='index.php';</script>";
}
?>

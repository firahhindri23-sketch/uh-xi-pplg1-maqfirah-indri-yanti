<?php include "koneksi.php"; ?>
<link rel="stylesheet" href="style.css">

<div class="container">
<h2>Data Dosen</h2>

<form method="GET">
    <input type="text" name="cari" placeholder="Cari nama dosen...">
    <button type="submit">Cari</button>
</form>
<br>

<a class="btn" href="tambah.php">+ Tambah Data</a>
<br><br>

<table>
<tr>
    <th>NIDN</th>
    <th>Nama Dosen</th>
    <th>Pendidikan</th>
    <th>Aksi</th>
</tr>

<?php
$cari = isset($_GET['cari']) ? $_GET['cari'] : '';

$sql = "SELECT * FROM tbl_fira WHERE nama_dosen LIKE '%$cari%' ";
$data = mysqli_query($koneksi, $sql);

while($row = mysqli_fetch_array($data)){
?>
<tr>
    <td><?= $row['nidn'] ?></td>
    <td><?= $row['nama_dosen'] ?></td>
    <td><?= $row['jenjang_pendidikan'] ?></td>
    <td>
        <a class="btn" href="detail.php?nidn=<?= $row['nidn'] ?>">Detail</a>
        <a class="btn" href="edit.php?nidn=<?= $row['nidn'] ?>">Edit</a>
        <a class="btn" href="delete.php?nidn=<?= $row['nidn'] ?>" onclick="return confirm('Hapus?')">Delete</a>
    </td>
</tr>
<?php } ?>
</table>
</div>

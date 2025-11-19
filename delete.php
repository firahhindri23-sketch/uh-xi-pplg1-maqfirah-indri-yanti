<?php
include "koneksi.php";

$id = $_GET['nidn'];
mysqli_query($koneksi, "DELETE FROM tbl_fira WHERE nidn='$id'");

echo "<script>alert('Data dihapus');window.location='index.php';</script>";
?>

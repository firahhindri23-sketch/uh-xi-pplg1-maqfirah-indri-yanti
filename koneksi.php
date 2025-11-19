<?php
$host     = "127.0.0.1:3307";  // tambahkan port 3307
$user     = "root";
$pass     = "";            // passwordmu
$db       = "uh_pwdpb_xi_maqfirah_indri_yanti";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>

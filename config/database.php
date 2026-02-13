<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "uas_plotting";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Gagal connect ke Database Minara: " . mysqli_connect_error());
}
?>
<?php
$host = "localhost";
$user = "xirpl3-16";
$pass = "0055063756";
$db   = "db_xirpl3-16_1";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
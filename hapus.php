<?php
include "koneksi.php";
$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM baju WHERE id_baju='$id'");

header("Location: index.php");
exit;
?>
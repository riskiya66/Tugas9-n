<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Data Baju</title>
</head>
<body>
  <h2>Tambah Data Baju</h2>
  <form action="" method="post">
    <p>Nama Baju: <input type="text" name="nama_baju" required></p>
    <p>Stok: <input type="number" name="stok" required></p>
    <p>Harga: <input type="number" name="harga" required></p>
    <p><input type="submit" name="simpan" value="Simpan"></p>
  </form>
  <a href="index.php">Kembali</a>

  <?php
  if (isset($_POST['simpan'])) {
      $nama_baju = $_POST['nama_baju'];
      $stok = $_POST['stok'];
      $harga = $_POST['harga'];

      $query = "INSERT INTO baju (nama_baju, stok, harga) VALUES ('$nama_baju', '$stok', '$harga')";
      mysqli_query($koneksi, $query);

      header("Location: index.php");
      exit;
  }
  ?>
</body>
</html>
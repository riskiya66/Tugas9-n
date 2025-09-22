<?php
include "koneksi.php";
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM baju WHERE id_baju='$id'");
$row = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ubah Data Baju</title>
</head>
<body>
  <h2>Ubah Data Baju</h2>
  <form action="" method="post">
    <p>Nama Baju: <input type="text" name="nama_baju" value="<?= $row['nama_baju']; ?>" required></p>
    <p>Stok: <input type="number" name="stok" value="<?= $row['stok']; ?>" required></p>
    <p>Harga: <input type="number" name="harga" value="<?= $row['harga']; ?>" required></p>
    <p><input type="submit" name="update" value="Update"></p>
  </form>
  <a href="index.php">Kembali</a>

  <?php
  if (isset($_POST['update'])) {
      $nama_baju = $_POST['nama_baju'];
      $stok = $_POST['stok'];
      $harga = $_POST['harga'];

      $query = "UPDATE baju SET nama_baju='$nama_baju', stok='$stok', harga='$harga' WHERE id_baju='$id'";
      mysqli_query($koneksi, $query);

      header("Location: index.php");
      exit;
  }
  ?>
</body>
</html>
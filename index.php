<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Baju</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f3f6fa;
      margin: 0;
      padding: 20px;
      color: #333;
    }

    h2 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 20px;
    }

    a {
      text-decoration: none;
    }

    /* tombol tambah */
    a[href="tambah.php"] {
      display: inline-block;
      background: #4CAF50;
      color: white;
      padding: 8px 15px;
      border-radius: 5px;
      margin: 10px 0 20px 0;
    }

    a[href="tambah.php"]:hover {
      background: #45a049;
    }
     /* tabel */
    table {
      width: 80%;
      margin: auto;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      border-radius: 8px;
      overflow: hidden;
    }

    th {
      background: #4a90e2;
      color: white;
      padding: 12px;
      text-align: center;
    }

    td {
      padding: 10px;
      text-align: center;
      border-bottom: 1px solid #ddd;
    }

    tr:hover {
      background-color: #f9f9f9;
    }

    /* tombol aksi */
    td a {
      padding: 6px 12px;
      border-radius: 4px;
      font-size: 13px;
      color: white;
    }
      td a[href*="ubah.php"] {
      background: #f0ad4e;
    }

    td a[href*="ubah.php"]:hover {
      background: #ec971f;
    }

    td a[href*="hapus.php"] {
      background: #d9534f;
    }

    td a[href*="hapus.php"]:hover {
      background: #c9302c;
    }
  </style>
</head>
<body>
  <h2>Data Baju</h2>
  <a href="tambah.php">Tambah Data</a>
  <br><br>
  <table border="0" cellpadding="8" cellspacing="0">
    <tr>
      <th>ID</th>
      <th>Nama Baju</th>
      <th>Stok</th>
      <th>Harga</th>
      <th>Aksi</th>
    </tr>
    <?php
    $result = mysqli_query($koneksi, "SELECT * FROM baju");
    while ($row = mysqli_fetch_assoc($result)) {
    ?>
    <tr>
      <td><?= $row['id_baju']; ?></td>
      <td><?= $row['nama_baju']; ?></td>
      <td><?= $row['stok']; ?></td>
      <td>Rp <?= number_format($row['harga'],0,',','.'); ?></td>
      <td>
        <a href="ubah.php?id=<?= $row['id_baju']; ?>">Ubah</a>
        <a href="hapus.php?id=<?= $row['id_baju']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
      </td>
    </tr>
    <?php } ?>
  </table>
</body>
</html>
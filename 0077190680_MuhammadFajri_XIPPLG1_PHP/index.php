<?php
include 'koneksi.php';
$cari = '';
if (isset($_GET['cari'])) {
  $cari = $_GET['cari'];
  $query = "SELECT * FROM barang WHERE kode_barang LIKE '%$cari%' OR nama_barang LIKE '%$cari%'";
} else {
  $query = "SELECT * FROM barang";
}
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Data Barang</title>
  <style>
    body {font-family: Arial; background: #f0f2f5; margin: 0; padding: 20px;}
    h2 {text-align: center; color: #333;}
    form {text-align: center; margin-bottom: 20px;}
    input[type=text] {padding: 8px; width: 300px;}
    input[type=submit], a.button {
      padding: 8px 12px; background: #106a39ff; color: #fff; text-decoration: none;
      border: none; border-radius: 4px; cursor: pointer;
    }
    a.button:hover, input[type=submit]:hover {background: rgba(12, 82, 44, 1);}
    table {width: 100%; border-collapse: collapse; background: #fff;}
    th, td {border: 1px solid #ccc; padding: 10px; text-align: center;}
    th {background: rgba(18, 128, 68, 1); color: white;}
  </style>
</head>
<body>
  <h2>Data Barang</h2>
  <form method="get" action="">
    <input type="text" name="cari" placeholder="Cari kode atau nama barang..." value="<?php echo $cari; ?>">
    <input type="submit" value="Cari">
    <a href="tambah_barang.php" class="button">Tambah Barang</a>
  </form>
  <table>
    <tr>
      <th>Kode Barang</th>
      <th>Nama Barang</th>
      <th>Jumlah</th>
      <th>Deskripsi</th>
      <th>Aksi</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?php echo $row['kode_barang']; ?></td>
      <td><?php echo $row['nama_barang']; ?></td>
      <td><?php echo $row['jml_barang']; ?></td>
      <td><?php echo $row['deskripsi_barang']; ?></td>
      <td>
        <a href="edit_barang.php?kode=<?php echo $row['kode_barang']; ?>" class="button">Edit</a>
        <a href="hapus_barang.php?kode=<?php echo $row['kode_barang']; ?>" class="button" style="background:#dc3545;">Hapus</a>
      </td>
    </tr>
    <?php } ?>
  </table>
</body>
</html>

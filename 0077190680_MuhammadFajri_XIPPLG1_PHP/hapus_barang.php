<?php
include "koneksi.php";
$kode = $_GET['kode'];
mysqli_query($koneksi, "DELETE FROM barang WHERE kode_barang='$kode'");
echo "<script>alert('Data berhasil dihapus');window.location='index.php';</script>";
?>

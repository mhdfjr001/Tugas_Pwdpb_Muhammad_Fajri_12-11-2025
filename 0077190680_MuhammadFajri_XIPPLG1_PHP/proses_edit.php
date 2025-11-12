<?php
include "koneksi.php";

$kode = $_POST['kode_barang'];
$nama = $_POST['nama_barang'];
$jml = $_POST['jml_barang'];
$desk = $_POST['deskripsi_barang'];

$sql = "UPDATE barang SET 
        nama_barang='$nama', 
        jml_barang='$jml', 
        deskripsi_barang='$desk' 
        WHERE kode_barang='$kode'";

if (mysqli_query($koneksi, $sql)) {
    echo "<script>alert('Data berhasil diperbarui');window.location='index.php';</script>";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>

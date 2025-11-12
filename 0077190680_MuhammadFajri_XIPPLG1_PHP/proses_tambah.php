<?php
include "koneksi.php";

$kode = $_POST['kode_barang'];
$nama = $_POST['nama_barang'];
$jml = $_POST['jml_barang'];
$desk = $_POST['deskripsi_barang'];

$cek = mysqli_query($koneksi, "SELECT * FROM barang WHERE kode_barang='$kode'");
if (mysqli_num_rows($cek) > 0) {
    echo "<script>alert('Kode barang sudah ada! Gunakan kode lain.');window.location='tambah_barang.php';</script>";
    exit;
}

$sql = "INSERT INTO barang (kode_barang, nama_barang, jml_barang, deskripsi_barang)
        VALUES ('$kode', '$nama', '$jml', '$desk')";

if (mysqli_query($koneksi, $sql)) {
    echo "<script>alert('Data berhasil disimpan');window.location='index.php';</script>";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>

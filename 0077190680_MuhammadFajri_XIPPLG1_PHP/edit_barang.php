<?php
include "koneksi.php";
$kode = $_GET['kode'];
$data = mysqli_query($koneksi, "SELECT * FROM barang WHERE kode_barang='$kode'");
$row = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <style>
        body { font-family: Arial; background-color: #f9f9f9; }
        .form-container {
            width: 400px; margin: 50px auto; padding: 20px; background: white;
            border: 1px solid #ccc; border-radius: 8px;
        }
        h2 { text-align: center; background: #b4e197; padding: 10px; margin-top: 0; }
        input[type=text], textarea {
            width: 95%; padding: 8px; margin: 8px 0; border: 1px solid #ccc; border-radius: 4px;
        }
        input[type=submit] {
            background-color: #4caf50; color: white; padding: 10px 15px; border: none; 
            border-radius: 4px; cursor: pointer;
        }
        input[type=submit]:hover { background-color: #45a049; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>EDIT DATA BARANG</h2>
        <form method="post" action="proses_edit.php">
            <input type="hidden" name="kode_barang" value="<?= $row['kode_barang'] ?>">
            <label>Nama Barang</label><br>
            <input type="text" name="nama_barang" value="<?= $row['nama_barang'] ?>" required><br>
            <label>Jumlah Barang</label><br>
            <input type="text" name="jml_barang" value="<?= $row['jml_barang'] ?>" required><br>
            <label>Deskripsi Barang</label><br>
            <textarea name="deskripsi_barang"><?= $row['deskripsi_barang'] ?></textarea><br>
            <input type="submit" value="Update">
        </form>
    </div>
</body>
</html>

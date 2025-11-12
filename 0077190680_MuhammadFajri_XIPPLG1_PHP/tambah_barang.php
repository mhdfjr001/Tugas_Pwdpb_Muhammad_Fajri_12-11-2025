<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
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
        a { text-decoration: none; color: #0066cc; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>TAMBAH DATA BARANG</h2>
        <form method="post" action="proses_tambah.php">
            <label>Kode Barang</label><br>
            <input type="text" name="kode_barang" required><br>
            <label>Nama Barang</label><br>
            <input type="text" name="nama_barang" required><br>
            <label>Jumlah Barang</label><br>
            <input type="text" name="jml_barang" required><br>
            <label>Deskripsi Barang</label><br>
            <textarea name="deskripsi_barang"></textarea><br>
            <input type="submit" value="Simpan">
        </form>
        <br>
        <a href="index.php">Kembali ke Daftar Barang</a>
    </div>
</body>
</html>

<?php
session_start();
if( !isset($_SESSION["login"]) ) {
    header("Location: login.php");
    exit;
}

require "functions.php";
//cek apakah tombol submit sudah pernah ditekan apa belum
if( isset ($_POST["submit"])) {
    
    // cek data berhasil ditambah atau tidak
    if( tambah($_POST) > 0) {
        echo "
            <script>
                alert('Success !');
                document.location.href = 'index.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Error !');
                document.location.href = 'tambah.php';
            </script>
        ";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Product</title>
</head>
<body>
    <h2>Tambah Data Product</h2>

    <form action="" method="post" enctype="multipart/form-data">
        <ul>
            <li>
                <label for="sku">SKU : </label>
                <input type="int" name="sku" id="sku" required>
            </li>
            <br>
            <li>                
                <label for="nama_product">Nama Product : </label>
                <input type="text" name="nama_product" id="nama_product" required>
            </li>
            <br>
            <li>                
                <label for="harga">Harga : </label>
                <input type="int" name="harga" id="harga" required>
            </li>
            <br>
            <li>
                <label for="stock">Stock : </label>
                <input type="int" name="stock" id="stock" required>
            </li>
            <br>
            <li>
                <label for="gambar">Gambar : </label>
                <input type="file" name="gambar" id="gambar" required>
            </li>
            <br>
            <li>
                <button type="submit" name="submit">Tambah</button>
            </li>
        </ul>
    </form>
    <a href="index.php">Kembali</a>
</body>
</html>
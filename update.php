<?php
session_start();
if( !isset($_SESSION["login"]) ) {
    header("Location: login.php");
    exit;
}

require "functions.php";

// ambil data di url
$id = $_GET["id"];

// query data product berdasarkan id
$pdt = query("SELECT * FROM product WHERE id = $id")[0];

//cek apakah tombol submit sudah pernah ditekan apa belum
if( isset ($_POST["submit"])) {
    
    // cek data berhasil diubah
    if( ubah($_POST) > 0) {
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
                document.location.href = 'index.php';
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
    <title>Update Data Product</title>
</head>
<body>
    <h2>Update Data Product</h2>

    <form action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name = "id" value="<?= $pdt["id"];?>">
        <input type="hidden" name = "gambarLama" value="<?= $pdt["gambar"];?>">
        <ul>
            <li>
                <label for="sku">SKU : </label>
                <input type="int" name="sku" id="sku" required value="<?= $pdt["sku"];?>">
            </li>
            <br>
            <li>                
                <label for="nama_product">Nama Product : </label>
                <input type="text" name="nama_product" id="nama_product" required value="<?= $pdt["nama_product"];?>">
            </li>
            <br>
            <li>                
                <label for="harga">Harga : </label>
                <input type="int" name="harga" id="harga" required value="<?= $pdt["harga"];?>">
            </li>
            <br>
            <li>
                <label for="stock">Stock : </label>
                <input type="int" name="stock" id="stock" required value="<?= $pdt["stock"];?>">
            </li>
            <br>
            <li>
                <label for="gambar">Gambar : </label>
                <img src="img/<?= $pdt["gambar"]; ?>" width="40"><br>
                <input type="file" name="gambar" id="gambar">
            </li>
            <br>
            <li>
                <button type="submit" name="submit">Ubah</button>
            </li>
        </ul>
    </form>
    <a href="index.php">Kembali</a>
</body>
</html>
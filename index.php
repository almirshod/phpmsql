<?php
session_start();
if( !isset($_SESSION["login"]) ) {
    header("Location: login.php");
    exit;
}

require "functions.php";

// pagination

// konfigurasi pagination
// $jumlahDataHalaman = 2;
// $jumlahData = count(query("SELECT * FROM product"));
// $jumlahHalaman = ceil($jumlahData / $jumlahDataHalaman);
// $halamanAktif = (isset($_GET["halaman"])) ? $_GET["halaman"] : 1;
// $awalData = ($jumlahDataHalaman * $halamanAktif ) - $jumlahDataHalaman;
// $product = query("SELECT * FROM product LIMIT $awalData, $jumlahDataHalaman");

$product = query("SELECT * FROM product");

// Tombil cari ditekan
if (isset($_POST["cari"])){
    $product = cari ($_POST["keyword"]);
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .loader {
            width: 170px;
            position: absolute;
            top: 94px;
            left: 190px;
            z-index: -1;
            display: none;

            @media print {
                .logout {
                    display: none;                    
                }
            }
            
        }
    </style>
</head>
<body>

    <a href="logout.php" class="logout">Logout</a>

    <h2>Daftar Product</h2>

    <a href="tambah.php">Tambah Product</a><br><br>
    <form action="" method="post">
        <input type="text" name="keyword" size="30" autofocus placeholder="Cari.." autocomplete="off" id="keyword">
        <button type = "submit" name="cari" id="tombol-cari">Search</button>
        <img src="img/lg.gif" class="loader">
    </form><br>

    <!-- navigasi page  -->
    <!-- <?php if( $halamanAktif > 1) : ?>
        <a href="?halaman=<?= $halamanAktif - 1; ?>">&laquo;</a>
    <?php endif;  ?>

    <?php for( $i = 1; $i <= $jumlahHalaman; $i ++) : ?>
        <?php if($i == $halamanAktif) : ?>
            <a href="?halaman=<?= $i; ?>" style="fontweight: bold; color: red;"><?= $i; ?></a>
        <?php else : ?>
            <a href="?halaman=<?= $i; ?>"><?= $i; ?></a>
        <?php endif; ?>
    <?php endfor; ?>

    <?php if( $halamanAktif < $jumlahHalaman) : ?>
        <a href="?halaman=<?= $halamanAktif + 1; ?>">&raquo;</a>
    <?php endif;  ?> -->


    <div id="container">
        <table border="1" cellpadding="10" cellspacing="0">
            <tr>
                <th>No.</th>
                <th>SKU</th>
                <th>Nama Produt</th>
                <th>Harga</th> 
                <th>Stock</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>

            <?php $i = 1; ?>
            <?php foreach($product as $row) {?>
            <tr>
                <td><?php echo $i;?></td>    
                <td><?php echo $row["sku"];?></td>    
                <td><?php echo $row["nama_product"];?></td>    
                <td>Rp. <?php echo $row["harga"];?></td>
                <td><?php echo $row["stock"];?></td>
                <td><img src="img/<?php echo $row ["gambar"];?>" width="50"></td>
                <td>
                    <a href="update.php?id=<?= $row["id"];?>">Ubah</a> |
                    <a href="hapus.php?id=<?= $row["id"];?>" onclick="return confirm('Anda yakin ingin menghapus <?=$row['nama_product'];?>');">Hapus</a>
                </td>
            </tr>
            <?php $i++; ?>
            <?php } ?>
        </table>
    </div>
<script src="js/jquery-4.0.0.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>
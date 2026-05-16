<?php
// koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "phpproduct");
// ambil data dari tabel phpproduct / query data
$result = mysqli_query($conn, "SELECT * FROM product");

// cara ambil data (fetch) product dari object result
// $product = mysqli_fetch_row($result); // mengembalilkan array numerik
// $product = mysqli_fetch_assoc($result); // mengembalilkan array assositive
// mysqli_fetch_array() // mengembalikan keduanya
// mysqli_fetch_object() // 

function query($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
    }
    return $rows;
}

function tambah($data){
    global $conn;

    // ambil data dari tiap elemen dalam form
    $sku = htmlspecialchars($data["sku"]);
    $nama_product = htmlspecialchars($data["nama_product"]);
    $harga = htmlspecialchars($data["harga"]);
    $stock = htmlspecialchars($data["stock"]);
    
    // upload gambar
    $gambar = upload();
    if( !$gambar ) {
        return false;
    }

    // query insert data
    $query = "INSERT INTO product VALUES ('', '$sku', '$nama_product', '$harga', '$stock', '$gambar')";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function upload(){
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    // cek apakah tidak gambar yang di upload
    if($error === 4){
        echo "<script> 
                    alert ('Upload Gambar Dulu !');
                </script>";
        return false;
    }

    // cek apakah yg di upload adalah gambar
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));
    if(!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        echo "<script> 
                    alert ('Yang Anda Upload Bukan Gambar');
                </script>";
        return false;
    }

    // cek ukuran gambar
    // generate nama baru
    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;



    if($ukuranFile > 1000000) {
        echo "<script> 
                    alert ('Ukuran Gambar Tidak Sesuai');
                </script>";
        return false;
    }

    // Upload gambar
    move_uploaded_file($tmpName, 'img/' . $namaFileBaru);
    return $namaFileBaru;
}

function hapus($id){
    global $conn;
    mysqli_query($conn, "DELETE FROM product WHERE id = $id");

    return mysqli_affected_rows($conn);
}

function ubah ($data) {
    global $conn;

    $id = $data["id"];
    $sku = htmlspecialchars($data["sku"]);
    $nama_product = htmlspecialchars($data["nama_product"]);
    $harga = htmlspecialchars($data["harga"]);
    $stock = htmlspecialchars($data["stock"]);
    $gambarLama = htmlspecialchars($data["gambarLama"]);

    // cek apakah user pilih gambar baru atau tidak
    if($_FILES['gambar']['error'] === 4){
        $gambar = $gambarLama;
    } else {
        $gambar = upload();
    }

    $query = "UPDATE product SET 
                sku = '$sku', 
                nama_product = '$nama_product', 
                harga = '$harga', 
                stock = '$stock', 
                gambar = '$gambar'
            WHERE id = $id ";
    mysqli_query($conn, $query);
 
    return mysqli_affected_rows($conn);
}

function cari($keyword){
    $query = "SELECT * FROM product WHERE 
                nama_product LIKE '%$keyword%' OR 
                sku LIKE '%$keyword%' OR 
                harga LIKE '%$keyword%'";
    
    return query($query);
}

function registrasi ($data){
    global $conn;

    $username = strtolower(stripcslashes($data["username"]));
    $password = mysqli_real_escape_string($conn, $data["password"]);
    $confirmPassword = mysqli_real_escape_string($conn, $data["confirmPassword"]);
    
    // cek username sudah exist apa belum
    $result = mysqli_query($conn, "SELECT username FROM user WHERE username = '$username'");

    if( mysqli_fetch_assoc($result)) {
        echo "<script>
                    alert('Username Already Exist')
                </script>";
        return false;
    }

    // cek confimasi password 
    if( $password !== $confirmPassword ) {
        echo "<script>
                    alert('Konfirmasi Password Tidak Sama !!')
                </script>";
        return false;
    }

    // Enkripsi Password
    $password = password_hash($password, PASSWORD_DEFAULT);    

    // TAMBAHKAN USER BARU KE DATABASE
    mysqli_query($conn, "INSERT INTO users VALUES ('', '$username', '$password')");

    return mysqli_affected_rows($conn);
}

?>
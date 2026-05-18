<?php
include("../koneksi.php");

if(isset($_GET['id_produk'])){
    $id_produk = $_GET['id'];
    $query = "SELECT * FROM `buku` WHERE id=$id";
    $result = mysqli_query($db, $query);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Edit daftar Daftar Buku</h1>
    <form action="data-buku.php" method="post">
        <?php 
        if( mysqli_num_rows($result)==1){
            while($row = mysqli_fetch_array($result)){

           
        ?>
        <fieldset>
        <br>
        id: <input type="text" name ="id_produk" value="<?php echo $row['id']?>"></br>
        <br>
        judul : <input type="text" name ="nama_produk" value="<?php echo $row['nama_produk']?>"></br>
        <br>
        penulis : <input type="text" name ="kategori" value="<?php echo $row['kategori']?>"></br>
        <br>
        penerbit : <input type="text" name ="harga" value="<?php echo $row['harga']?>"></br>
        <br>
        tahun_terbit : <input type="text" name ="stok" value="<?php echo $row['stok']?>"></br>
        <button type="submit" name= "submit" value="simpan">simpan</button>

        </fieldset>
        <?php
         }
        }
        ?>
    </form>
</body>
</html>
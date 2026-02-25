<?php
include '../koneksi.php';
if(isset($_GET['kodebrg'])) {
    $kode_brg =$_GET['kode_brg'];
    $query ="SELECT *FROM barang WHERE kode_brg =$kode_brg";
    $result =mysqli_query($sb, $query);   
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
    <h1>Tambah barang</h1>
    <form action="proses-barang.php" method ="post">
        <?php
        if(mysqli_num_rows ($result) ==1){
            while($row =mysqli_fatch_array($result)){

        
        ?>
        <fieldset>
        <br>
        Kode barang: <input type="text" name="kode_brg" value="<?php echo $row['kode_brg']?>"><br />
        <br>
        Nama barang: <input type="text" name="nama_brg"><br />
        <br>
        Merk: <input type="text" name="merk"><br />
        <br>
        Harga Barang: <input type="number" name="harga"><br />
        <br>
        Jumlah Persediaan: <input type="number" name="jml"><br />
        <br>
        <button type="submit" name="submit">Simpan</button>
    </fieldset>
    <?php
    }
}
?>
</body>
</html>
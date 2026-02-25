<?php
include'../koneksi.php;

if(isset($_GET['kode_brg'])) {
    $kode = $_GET['kode_brg'];
    $query = "SELECT * FROM barang WHERE kode_barang = '$kode'";
    $result = mysqli_query($db, $query);

}
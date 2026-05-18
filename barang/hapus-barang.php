<?php
include("../koneksi.php");

if(isset($_GET['id'])) {
$kode_brg = $_GET['id']; 

$sql = "DELETE FROM barang WHERE id=$id";
$query = mysqli_query($db, $sql);

if($query){
    header('Location: daftar-buku.php');
} else {
    die("gagal menghapus...");
}
} else {
    die("akses dilarang..");
}


?>
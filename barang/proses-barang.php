<?php
include("../koneksi.php");

if(isset($_POST['kode-brg'])) {
    $kode = $_POST['kode-brg'];
    $nama = $_POST['nama-brg'];
    $merk = $_POST['merk-brg'];
    $harga = $_POST['harga-brg'];
    $jml = $_POST['jml-brg'];
}

$query = "INSERT INTO barang
    VALUES ('$kode', '$nama', '$merk', '$harga', '$jml')";

$result = mysqli_query($db, $query);

if ($result) {
    alert("Data Berhasil di Simpan");
    header("Location: data-barang.php");
} else {
    alert("Data Gagal di Simpan");
}
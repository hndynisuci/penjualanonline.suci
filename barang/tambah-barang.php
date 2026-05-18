<?php
include '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Daftar Buku</h1>
    <form action="proses-tambah-buku.php" method ="post">
        <fieldset>
        <br>
        id: <input type="text" name="id"><br />
        <br>
        judul: <input type="text" name="judul"><br />
        <br>
        penulis: <input type="text" name="penulis"><br />
        <br>
        penerbit: <input type="number" name="penerbit"><br />
        <br>
        tahun_terbit: <input type="number" name="tahun_terbit"><br />
        <br>
        
        <button type="submit" name="submit">Simpan</button>
    </fieldset>
    </form>
</body>
</html>
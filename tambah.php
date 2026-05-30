<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
</head>
<body>

<h2>Tambah Data Mahasiswa</h2>

<form action="simpan.php" method="POST">

    Nama:
    <input type="text" name="nama" required>
    <br><br>

    NRP:
    <input type="text" name="nrp" required>
    <br><br>

    Jurusan:
    <input type="text" name="jurusan" required>
    <br><br>

    <button type="submit">
        Simpan
    </button>

</form>

</body>
</html>
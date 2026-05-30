<?php

include 'db.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$nrp = $_POST['nrp'];
$jurusan = $_POST['jurusan'];

mysqli_query(
    $koneksi,
    "UPDATE mahasiswa
     SET
     nama='$nama',
     nrp='$nrp',
     jurusan='$jurusan'
     WHERE id='$id'"
);

header("Location: data_mahasiswa.php");

?>
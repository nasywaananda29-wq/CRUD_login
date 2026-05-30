<?php

include 'db.php';

$nama = $_POST['nama'];
$nrp = $_POST['nrp'];
$jurusan = $_POST['jurusan'];

mysqli_query(
    $koneksi,
    "INSERT INTO mahasiswa(nama,nrp,jurusan)
    VALUES('$nama','$nrp','$jurusan')"
);

header("Location: data_mahasiswa.php");

?>
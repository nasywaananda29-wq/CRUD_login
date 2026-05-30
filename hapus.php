<?php
session_start();

include 'db.php';

$id = $_GET['id'];

mysqli_query(
    $koneksi,
    "DELETE FROM mahasiswa
     WHERE id='$id'"
);

header("Location: data_mahasiswa.php");
exit;
?>
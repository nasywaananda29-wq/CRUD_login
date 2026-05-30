<?php

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_crud"
);

if(!$koneksi){
    die("Koneksi gagal");
}

?>
<?php

include 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM users
     WHERE username='$username'
     AND password='$password'"
);

session_start();

if(mysqli_num_rows($query) > 0){

    $_SESSION['username'] = $username;

    header("Location: dashboard.php");

}else{

    echo "Login gagal";

}




?>
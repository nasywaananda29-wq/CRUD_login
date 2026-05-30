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
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">

    <div class="border rounded p-4">

        <h2>Dashboard Admin</h2>

        <hr>

        <p>
            Selamat datang di Sistem Informasi Data Mahasiswa.
        </p>

        <div class="mt-4">

            <a href="data_mahasiswa.php"
               class="btn btn-outline-dark">
                Kelola Data Mahasiswa
            </a>

            <a href="logout.php"
               class="btn btn-outline-secondary">
                Logout
            </a>

        </div>

    </div>

</div>
</body>
</html>
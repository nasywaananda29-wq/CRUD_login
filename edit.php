<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}
?>
<?php
include 'db.php';

$id = $_GET['id'];

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM mahasiswa WHERE id='$id'"
);

$row = mysqli_fetch_assoc($data);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
</head>
<body>

<h2>Edit Data Mahasiswa</h2>

<form action="update.php" method="POST">

    <input type="hidden" name="id" value="<?= $row['id']; ?>">

    Nama:
    <input type="text" name="nama"
           value="<?= $row['nama']; ?>" required>
    <br><br>

    NRP:
    <input type="text" name="nrp"
           value="<?= $row['nrp']; ?>" required>
    <br><br>

    Jurusan:
    <input type="text" name="jurusan"
           value="<?= $row['jurusan']; ?>" required>
    <br><br>

    <button type="submit">
        Update
    </button>

</form>

</body>
</html>
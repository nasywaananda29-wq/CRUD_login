<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}
?>
<?php
include 'db.php';

$data = mysqli_query($koneksi, "SELECT * FROM mahasiswa");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
<h2 class="mb-4">Data Mahasiswa</h2>

<div class="mb-3">
    <a href="tambah.php" class="btn btn-outline-dark">
    + Tambah Data
</a>

<a href="logout.php" class="btn btn-outline-dark">
    Logout
</a>
</div>
<br><br>

<table class="table table-striped table-hover table-bordered text-center">
    <tr>
        <th>NO</th>
        <th>Nama</th>
        <th>NRP</th>
        <th>Jurusan</th>
        <th>Aksi</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($data)){ ?>

    <tr>
        <td><?= $row['id']; ?></td>
        <td><?= $row['nama']; ?></td>
        <td><?= $row['nrp']; ?></td>
        <td><?= $row['jurusan']; ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id']; ?>">
                Edit
            </a>

            |

            <a href="hapus.php?id=<?= $row['id']; ?>"
                onclick="return confirm('Yakin ingin menghapus data ini?')">
                Hapus
            </a>
        </td>
    </tr>

    <?php } ?>

</table>
</div>
</body>
</html>
<?php
include 'koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM buku");
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Data Buku</h2>

<a href="tambah.php">+ Tambah Buku</a>

<table border="1">
    <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Tahun</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    while($row = mysqli_fetch_array($data)){
    ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['judul']; ?></td>
        <td><?= $row['penulis']; ?></td>
        <td><?= $row['tahun']; ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id']; ?>">Edit</a>
            |
            <a href="hapus.php?id=<?= $row['id']; ?>"
               onclick="return confirm('Hapus data?')">
               Hapus
            </a>
        </td>
    </tr>
    <?php } ?>

</table>

</body>
</html>
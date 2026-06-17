<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM buku WHERE id='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $tahun = $_POST['tahun'];

    mysqli_query($conn,
    "UPDATE buku SET
    judul='$judul',
    penulis='$penulis',
    tahun='$tahun'
    WHERE id='$id'");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
</head>
<body>

<h2>Edit Buku</h2>

<form method="POST">
    Judul:
    <input type="text" name="judul"
           value="<?= $d['judul']; ?>" required><br><br>

    Penulis:
    <input type="text" name="penulis"
           value="<?= $d['penulis']; ?>" required><br><br>

    Tahun:
    <input type="number" name="tahun"
           value="<?= $d['tahun']; ?>" required><br><br>

    <button type="submit" name="update">Update</button>
</form>

</body>
</html>
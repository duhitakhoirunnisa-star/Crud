<?php
$conn = mysqli_connect("localhost", "root", "", "crud");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
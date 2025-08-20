<?php
$koneksi = mysqli_connect("localhost", "root", "", "coffee");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
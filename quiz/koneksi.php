<?php
$koneksi = mysqli_connect("localhost", "root", "", "kedai_kopi");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
<?php
include "koneksi.php";

$id = $_GET['id'];

$cek = mysqli_query($koneksi,
"SELECT * FROM detail_transaksi WHERE menu_id='$id'");

if (mysqli_num_rows($cek) > 0) {
    echo "Menu sudah pernah digunakan dalam transaksi, tidak dapat dihapus.";
    echo "<br><a href='menu.php'>Kembali</a>";
} else {
    mysqli_query($koneksi, "DELETE FROM menu WHERE id='$id'");
    header("Location: menu.php");
}
?>
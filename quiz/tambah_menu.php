<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_menu'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    mysqli_query($koneksi, "INSERT INTO menu
    (nama_menu, kategori, harga, stok)
    VALUES ('$nama', '$kategori', '$harga', '$stok')");

    header("Location: menu.php");
}
?>

<h2>Tambah Menu</h2>

<form method="POST">
    Nama Menu:
    <input type="text" name="nama_menu" required><br><br>

    Kategori:
    <select name="kategori">
        <option value="Kopi">Kopi</option>
        <option value="Non-Kopi">Non-Kopi</option>
        <option value="Makanan">Makanan</option>
    </select><br><br>

    Harga:
    <input type="number" name="harga" required><br><br>

    Stok:
    <input type="number" name="stok" required><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>
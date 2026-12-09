<?php
include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM menu WHERE id='$id'");
$d = mysqli_fetch_array($data);

if (isset($_POST['update'])) {
    $nama = $_POST['nama_menu'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    mysqli_query($koneksi, "UPDATE menu SET
    nama_menu='$nama',
    kategori='$kategori',
    harga='$harga',
    stok='$stok'
    WHERE id='$id'");

    header("Location: menu.php");
}
?>

<h2>Edit Menu</h2>

<form method="POST">
    Nama Menu:
    <input type="text" name="nama_menu"
    value="<?php echo $d['nama_menu']; ?>"><br><br>

    Kategori:
    <select name="kategori">
        <option value="Kopi">Kopi</option>
        <option value="Non-Kopi">Non-Kopi</option>
        <option value="Makanan">Makanan</option>
    </select><br><br>

    Harga:
    <input type="number" name="harga"
    value="<?php echo $d['harga']; ?>"><br><br>

    Stok:
    <input type="number" name="stok"
    value="<?php echo $d['stok']; ?>"><br><br>

    <button type="submit" name="update">Update</button>
</form>
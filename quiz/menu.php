<?php
include "koneksi.php";
?>

<h2>Data Menu Kedai Kopi Senja</h2>

<a href="index.php">Kembali</a> |
<a href="tambah_menu.php">Tambah Menu</a>

<br><br>

<table border="1" cellpadding="8">
<tr>
    <th>No</th>
    <th>Nama Menu</th>
    <th>Kategori</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
$data = mysqli_query($koneksi, "SELECT * FROM menu");

while ($d = mysqli_fetch_array($data)) {
?>

<tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo $d['nama_menu']; ?></td>
    <td><?php echo $d['kategori']; ?></td>
    <td><?php echo $d['harga']; ?></td>
    <td><?php echo $d['stok']; ?></td>
    <td>
        <a href="edit_menu.php?id=<?php echo $d['id']; ?>">Edit</a> |
        <a href="hapus_menu.php?id=<?php echo $d['id']; ?>"
        onclick="return confirm('Hapus menu ini?')">Hapus</a>
    </td>
</tr>

<?php } ?>

</table>
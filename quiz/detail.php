<?php
include "koneksi.php";
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id='$id'");
$t = mysqli_fetch_assoc($data);
if (!$t) {
    die("Transaksi tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembelian</title>
    <style>
    @media print {
        button, a {
            display: none;
        }
    }
    </style>
</head>

<body>
    <h2>KEDAI KOPI SENJA</h2>
    <h3>Struk Pembelian</h3>
    <p>
        Kode Transaksi: <?php echo $t['kode_transaksi']; ?><br>
        Nama Pelanggan: <?php echo $t['nama_pelanggan']; ?><br>
        Tanggal: <?php echo $t['tanggal_transaksi']; ?>
    </p>
    <table border="1" cellpadding="8">
        <tr>
            <th>Nama Menu</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
        </tr>

<?php
$detail = mysqli_query($koneksi, "SELECT detail_transaksi.*, menu.nama_menu FROM detail_transaksi JOIN menu ON detail_transaksi.menu_id = menu.id WHERE transaksi_id='$id'");
while ($d = mysqli_fetch_array($detail)) {
?>

<tr>
    <td><?php echo $d['nama_menu']; ?></td>
    <td>Rp<?php echo number_format($d['harga_satuan']); ?></td>
    <td><?php echo $d['jumlah']; ?></td>
    <td>Rp<?php echo number_format($d['subtotal']); ?></td>
</tr>

<?php } ?>

</table>

<h3>Total Bayar: Rp<?php echo number_format($t['total_bayar']); ?></h3>
    <button onclick="window.print()">Cetak Struk</button>
    <br><br>
    <a href="riwayat.php">Kembali ke Riwayat</a>
</body>
</html>

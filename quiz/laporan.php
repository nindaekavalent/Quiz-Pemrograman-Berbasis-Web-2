<?php
include "koneksi.php";

$tanggal_awal = "";
$tanggal_akhir = "";

$where = "";

if (isset($_GET['cari'])) {

    $tanggal_awal = $_GET['tanggal_awal'];
    $tanggal_akhir = $_GET['tanggal_akhir'];

    if (!empty($tanggal_awal) && !empty($tanggal_akhir)) {
        $where = " WHERE DATE(tanggal_transaksi) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'";
    }
}

// Data transaksi
$query = "SELECT * FROM transaksi $where ORDER BY tanggal_transaksi DESC";
$data = mysqli_query($koneksi, $query);

$jumlah_transaksi = mysqli_num_rows($data);

// Total omset
$query_omset = mysqli_query($koneksi,
"SELECT SUM(total_bayar) AS total FROM transaksi $where");

$total_pendapatan = mysqli_fetch_assoc($query_omset);

// Menu paling laris
$query_laris = mysqli_query($koneksi,
"SELECT menu.nama_menu,
SUM(detail_transaksi.jumlah) AS total_terjual,
SUM(detail_transaksi.subtotal) AS total_omset
FROM detail_transaksi
JOIN menu ON detail_transaksi.menu_id = menu.id
JOIN transaksi ON detail_transaksi.transaksi_id = transaksi.id
$where
GROUP BY menu.id, menu.nama_menu
ORDER BY total_terjual DESC
LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan</title>

    <style>
    @media print {
        button, a, form {
            display: none;
        }
    }
    </style>
</head>

<body>

<h2>Laporan Penjualan Kedai Kopi Senja</h2>

<a href="index.php">Kembali</a>

<br><br>

<h3>Filter Periode Laporan</h3>

<form method="GET">

    Dari Tanggal:
    <input type="date" name="tanggal_awal"
    value="<?php echo $tanggal_awal; ?>" required>

    Sampai Tanggal:
    <input type="date" name="tanggal_akhir"
    value="<?php echo $tanggal_akhir; ?>" required>

    <button type="submit" name="cari">Tampilkan</button>

    <a href="laporan.php">Reset</a>

</form>

<br>

<h3>Ringkasan Penjualan</h3>

<p>
    Periode:
    <?php
    if (!empty($tanggal_awal) && !empty($tanggal_akhir)) {
        echo date('d-m-Y', strtotime($tanggal_awal));
        echo " sampai ";
        echo date('d-m-Y', strtotime($tanggal_akhir));
    } else {
        echo "Semua Periode";
    }
    ?>
</p>

<p>
    Jumlah Transaksi:
    <?php echo $jumlah_transaksi; ?>
</p>

<p>
    Omset Penjualan:
    Rp<?php echo number_format($total_pendapatan['total'] ?? 0); ?>
</p>

<br>

<h3>Menu Paling Laris</h3>

<table border="1" cellpadding="8">

<tr>
    <th>No</th>
    <th>Nama Menu</th>
    <th>Total Terjual</th>
    <th>Total Omset</th>
</tr>

<?php
$no = 1;

if (mysqli_num_rows($query_laris) > 0) {

    while ($l = mysqli_fetch_array($query_laris)) {
?>

<tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo $l['nama_menu']; ?></td>
    <td><?php echo $l['total_terjual']; ?></td>
    <td>Rp<?php echo number_format($l['total_omset']); ?></td>
</tr>

<?php
    }

} else {
?>

<tr>
    <td colspan="4">Belum ada menu yang terjual.</td>
</tr>

<?php } ?>

</table>

<br>

<h3>Detail Transaksi</h3>

<table border="1" cellpadding="8">

<tr>
    <th>No</th>
    <th>Kode Transaksi</th>
    <th>Nama Pelanggan</th>
    <th>Total Bayar</th>
    <th>Tanggal</th>
</tr>

<?php
$no = 1;

while ($d = mysqli_fetch_array($data)) {
?>

<tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo $d['kode_transaksi']; ?></td>
    <td><?php echo $d['nama_pelanggan']; ?></td>
    <td>Rp<?php echo number_format($d['total_bayar']); ?></td>
    <td><?php echo $d['tanggal_transaksi']; ?></td>
</tr>

<?php } ?>

</table>

<?php
if ($jumlah_transaksi == 0) {
    echo "<p>Tidak ada transaksi pada periode tersebut.</p>";
}
?>

<br>

<button onclick="window.print()">Cetak Laporan</button>

</body>
</html>
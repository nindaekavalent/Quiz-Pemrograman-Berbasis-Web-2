<?php
include "koneksi.php";

$tanggal_awal = "";
$tanggal_akhir = "";

$query = "SELECT * FROM transaksi WHERE 1=1";

if (isset($_GET['cari'])) {

    $tanggal_awal = $_GET['tanggal_awal'];
    $tanggal_akhir = $_GET['tanggal_akhir'];

    if (!empty($tanggal_awal) && !empty($tanggal_akhir)) {
        $query .= " AND DATE(tanggal_transaksi) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'";
    }
}

$query .= " ORDER BY id DESC";

$data = mysqli_query($koneksi, $query);
?>

<h2>Riwayat Transaksi</h2>

<a href="index.php">Kembali</a>

<br><br>

<h3>Filter Riwayat Transaksi</h3>

<form method="GET">

    Dari Tanggal:
    <input type="date" name="tanggal_awal"
    value="<?php echo $tanggal_awal; ?>" required>

    Sampai Tanggal:
    <input type="date" name="tanggal_akhir"
    value="<?php echo $tanggal_akhir; ?>" required>

    <button type="submit" name="cari">Cari</button>

    <a href="riwayat.php">Reset</a>

</form>

<br>

<table border="1" cellpadding="8">

<tr>
    <th>No</th>
    <th>Kode Transaksi</th>
    <th>Nama Pelanggan</th>
    <th>Total Bayar</th>
    <th>Tanggal</th>
    <th>Aksi</th>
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
    <td>
        <a href="detail.php?id=<?php echo $d['id']; ?>">
        Lihat Detail</a>
    </td>
</tr>

<?php } ?>

</table>

<?php
if (mysqli_num_rows($data) == 0) {
    echo "<p>Tidak ada transaksi pada periode tersebut.</p>";
}
?>
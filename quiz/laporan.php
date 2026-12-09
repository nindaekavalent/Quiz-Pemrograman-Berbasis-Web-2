<?php
include "koneksi.php";
$tanggal_awal = "";
$tanggal_akhir = "";
$where_transaksi = "";
$where_laris = "";
if (isset($_GET['cari'])) {
    $tanggal_awal = $_GET['tanggal_awal'];
    $tanggal_akhir = $_GET['tanggal_akhir'];
    if (
        !empty($tanggal_awal) &&
        !empty($tanggal_akhir) &&
        preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_awal) &&
        preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_akhir)
    ) {
        $awal = mysqli_real_escape_string($koneksi, $tanggal_awal);
        $akhir = mysqli_real_escape_string($koneksi, $tanggal_akhir);
        $where_transaksi = " WHERE DATE(tanggal_transaksi) BETWEEN '$awal' AND '$akhir'";
        $where_laris = " WHERE DATE(transaksi.tanggal_transaksi) BETWEEN '$awal' AND '$akhir'";
    }
}
$query = "SELECT * FROM transaksi $where_transaksi ORDER BY tanggal_transaksi DESC";
$data = mysqli_query($koneksi, $query);
$jumlah_transaksi = mysqli_num_rows($data);
$query_omset = mysqli_query($koneksi, "SELECT SUM(total_bayar) AS total FROM transaksi $where_transaksi");
$total_pendapatan = mysqli_fetch_assoc($query_omset);

$query_laris = mysqli_query($koneksi, "SELECT menu.nama_menu, SUM(detail_transaksi.jumlah) AS total_terjual, SUM(detail_transaksi.subtotal) AS total_omset FROM detail_transaksi JOIN menu ON detail_transaksi.menu_id = menu.id JOIN transaksi ON detail_transaksi.transaksi_id = transaksi.id
$where_laris GROUP BY menu.id, menu.nama_menu ORDER BY total_terjual DESC LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #333;
            margin: 30px;
        }
        .navigasi {
            margin-bottom: 25px;
        }
        .navigasi a {
            text-decoration: none;
            color: #333;
            margin-right: 15px;
        }
        .filter {
            background: #f5f5f5;
            padding: 15px;
            margin-bottom: 25px;
        }
        .filter input {
            padding: 6px;
            margin: 5px;
        }
        .filter button,
        .filter a {
            padding: 7px 12px;
            cursor: pointer;
        }
        .judul {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .judul h2 {
            margin-bottom: 5px;
        }
        .judul p {
            margin: 5px;
            color: #666;
        }
        h3 {
            margin-top: 25px;
            margin-bottom: 12px;
            font-size: 16px;
        }
        .ringkasan {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }
        .kotak {
            flex: 1;
            border: 1px solid #ccc;
            padding: 12px;
        }
        .kotak p {
            margin: 5px 0;
            color: #666;
        }
        .kotak h3 {
            margin: 5px 0;
            font-size: 18px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background: #e8e8e8;
            font-weight: bold;
        }
        th, td {
            border: 1px solid #999;
            padding: 9px;
            text-align: left;
        }
        th:first-child,
        td:first-child {
            text-align: center;
            width: 40px;
        }
        .kosong {
            text-align: center;
            padding: 15px;
            color: #666;
        }
        .tombol-cetak {
            padding: 10px 18px;
            cursor: pointer;
        }
        @page {
            size: A4;
            margin: 15mm;
        }
        @media print {
            body {
                margin: 0;
                font-size: 11px;
                color: #000;
            }
            .navigasi,
            .filter,
            .tombol-cetak {
                display: none !important;
            }
            .judul {
                margin-bottom: 18px;
            }
            .judul h2 {
                font-size: 19px;
            }
            h3 {
                font-size: 13px;
                margin-top: 18px;
            }
            .ringkasan {
                gap: 10px;
                margin-bottom: 15px;
            }
            .kotak {
                padding: 10px;
            }
            .kotak h3 {
                font-size: 15px;
            }
            table {
                page-break-inside: auto;
            }
            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
            thead {
                display: table-header-group;
            }
            th {
                background: #e8e8e8 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            th, td {
                padding: 7px;
            }
        }
    </style>
</head>

<body>
<div class="navigasi">
    <a href="index.php">Kembali</a>
</div>
    
<div class="filter">
    <h3>Filter Periode Laporan</h3>
    <form method="GET">
        Dari Tanggal:
        <input type="date" name="tanggal_awal"
        value="<?php echo htmlspecialchars($tanggal_awal); ?>"
        required>
        Sampai Tanggal:
        <input type="date" name="tanggal_akhir"
        value="<?php echo htmlspecialchars($tanggal_akhir); ?>"
        required>
        <button type="submit" name="cari">Tampilkan</button>
        <a href="laporan.php">Reset</a>
    </form>
</div>

<div class="judul">
    <h2>LAPORAN PENJUALAN</h2>
    <p><b>KEDAI KOPI SENJA</b></p>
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
</div>

<h3>Ringkasan Penjualan</h3>
<div class="ringkasan">
    <div class="kotak">
        <p>Jumlah Transaksi</p>
        <h3><?php echo $jumlah_transaksi; ?></h3>
    </div>
    
    <div class="kotak">
        <p>Total Omset Penjualan</p>
        <h3>
            Rp<?php echo number_format($total_pendapatan['total'] ?? 0, 0, ',', '.'); ?>
        </h3>
    </div>
</div>

<h3>Menu Paling Laris</h3>
<table>
<thead>
<tr>
    <th>No</th>
    <th>Nama Menu</th>
    <th>Total Terjual</th>
    <th>Total Omset</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;
if (mysqli_num_rows($query_laris) > 0) {
    while ($l = mysqli_fetch_assoc($query_laris)) {
?>

<tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo htmlspecialchars($l['nama_menu']); ?></td>
    <td><?php echo $l['total_terjual']; ?></td>
    <td>Rp<?php echo number_format($l['total_omset'], 0, ',', '.'); ?></td>
</tr>

<?php
    }
} else {
?>

<tr>
    <td colspan="4" class="kosong">
        Belum ada menu yang terjual.
    </td>
</tr>

<?php } ?>

</tbody>
</table>

<h3>Detail Transaksi</h3>
<table>
<thead>
<tr>
    <th>No</th>
    <th>Kode Transaksi</th>
    <th>Nama Pelanggan</th>
    <th>Total Bayar</th>
    <th>Tanggal Transaksi</th>
</tr>
</thead>

<tbody>
<?php
$no = 1;
if ($jumlah_transaksi > 0) {
    while ($d = mysqli_fetch_assoc($data)) {
?>

<tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo htmlspecialchars($d['kode_transaksi']); ?></td>
    <td><?php echo htmlspecialchars($d['nama_pelanggan']); ?></td>
    <td>Rp<?php echo number_format($d['total_bayar'], 0, ',', '.'); ?></td>
    <td>
        <?php echo date('d-m-Y H:i', strtotime($d['tanggal_transaksi'])); ?>
    </td>
</tr>

<?php
    }

} else {
?>

<tr>
    <td colspan="5" class="kosong">
        Tidak ada transaksi pada periode ini.
    </td>
</tr>

<?php } ?>

</tbody>
</table>

<br>
<button class="tombol-cetak" onclick="window.print()">Cetak Laporan</button>
</body>
</html>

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
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #333;
        }
        .struk {
            width: 350px;
            margin: 30px auto;
            padding: 20px;
            border: 1px solid #ccc;
        }
        .judul {
            text-align: center;
            border-bottom: 1px dashed #333;
            padding-bottom: 10px;
        }
        .judul h2 {
            margin: 5px;
        }
        .judul p {
            margin: 5px;
        }
        .informasi {
            margin: 15px 0;
            line-height: 1.8;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 7px 3px;
            border-bottom: 1px dashed #999;
        }
        th {
            text-align: left;
        }
        .angka {
            text-align: right;
        }
        .total {
            text-align: right;
            border-top: 1px dashed #333;
            margin-top: 15px;
            padding-top: 10px;
        }
        .penutup {
            text-align: center;
            margin-top: 25px;
            border-top: 1px dashed #333;
            padding-top: 12px;
        }
        .aksi {
            text-align: center;
            margin-top: 20px;
        }
        @media print {
            @page {
                size: A4;
                margin: 0;
            }
            body {
                margin: 0;
            }
            .struk {
                margin: 0 auto;
                margin-top: 30mm;
                border: none;
                width: 350px;
            }
            .aksi {
                display: none;
            }
        }
    </style>
</head>

<body>
<div class="struk">
    <div class="judul">
        <h2>KEDAI KOPI SENJA</h2>
        <p>Struk Pembelian</p>
        <p>Terima kasih telah berkunjung!</p>
    </div>

    <div class="informasi">
        Kode Transaksi: <?php echo $t['kode_transaksi']; ?><br>
        Nama Pelanggan: <?php echo $t['nama_pelanggan']; ?><br>
        Tanggal: <?php echo date('d-m-Y H:i', strtotime($t['tanggal_transaksi'])); ?>
    </div>

    <table>
        <tr>
            <th>Nama Menu</th>
            <th class="angka">Harga</th>
            <th class="angka">Qty</th>
            <th class="angka">Subtotal</th>
        </tr>

        <?php
        $detail = mysqli_query($koneksi, "SELECT detail_transaksi.*, menu.nama_menu FROM detail_transaksi  JOIN menu ON detail_transaksi.menu_id = 										menu.id WHERE transaksi_id='$id'");
        while ($d = mysqli_fetch_array($detail)) {
        ?>

        <tr>
            <td><?php echo htmlspecialchars($d['nama_menu']); ?></td>
            <td class="angka"><?php echo number_format($d['harga_satuan']); ?></td>
            <td class="angka"><?php echo $d['jumlah']; ?></td>
            <td class="angka"><?php echo number_format($d['subtotal']); ?></td>
        </tr>

        <?php } ?>

    </table>

    <div class="total">
        <h3>
            Total Bayar: Rp<?php echo number_format($t['total_bayar']); ?>
        </h3>
    </div>

    <div class="penutup">
        <p>Terima kasih atas kunjungan Anda.</p>
        <p>Selamat menikmati!</p>
    </div>
</div>

<div class="aksi">
    <button onclick="window.print()">Cetak Struk</button>
    <br><br>
    <a href="riwayat.php">Kembali ke Riwayat</a>
</div>
</body>
</html>

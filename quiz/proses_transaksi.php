<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {

    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $menu_id = $_POST['menu_id'];
    $jumlah = $_POST['jumlah'];

    mysqli_begin_transaction($koneksi);

    try {

        $items = array();
        $total = 0;

        for ($i = 0; $i < count($menu_id); $i++) {

            $id = (int)$menu_id[$i];
            $qty = (int)$jumlah[$i];

            if ($id <= 0 || $qty <= 0) {
                throw new Exception("Menu dan jumlah harus diisi dengan benar.");
            }

            $cek = mysqli_query($koneksi,
            "SELECT * FROM menu WHERE id='$id' FOR UPDATE");

            $menu = mysqli_fetch_assoc($cek);

            if (!$menu) {
                throw new Exception("Menu tidak ditemukan.");
            }

            if ($qty > $menu['stok']) {
                throw new Exception("Stok " . $menu['nama_menu'] . " tidak mencukupi!");
            }

            $subtotal = $menu['harga'] * $qty;

            $items[] = array(
                'id' => $id,
                'harga' => $menu['harga'],
                'jumlah' => $qty,
                'subtotal' => $subtotal
            );

            $total += $subtotal;
        }

        if (count($items) == 0) {
            throw new Exception("Transaksi harus memiliki item.");
        }

        $kode = "TRX-" . date("Ymd") . "-" . date("His");

        mysqli_query($koneksi, "INSERT INTO transaksi
        (kode_transaksi, nama_pelanggan, total_bayar)
        VALUES ('$kode', '$nama', '$total')");

        $transaksi_id = mysqli_insert_id($koneksi);

        foreach ($items as $item) {

            $id = $item['id'];
            $harga = $item['harga'];
            $qty = $item['jumlah'];
            $subtotal = $item['subtotal'];

            mysqli_query($koneksi, "INSERT INTO detail_transaksi
            (transaksi_id, menu_id, harga_satuan, jumlah, subtotal)
            VALUES ('$transaksi_id', '$id', '$harga', '$qty', '$subtotal')");

            mysqli_query($koneksi,
            "UPDATE menu SET stok = stok - $qty WHERE id='$id'");
        }

        mysqli_commit($koneksi);

        echo "<script>
        alert('Transaksi berhasil disimpan!');
        window.location='detail.php?id=$transaksi_id';
        </script>";

    } catch (Exception $e) {

        mysqli_rollback($koneksi);

        echo "<script>
        alert(" . json_encode($e->getMessage()) . ");
        window.location='transaksi.php';
        </script>";
    }
}
?>
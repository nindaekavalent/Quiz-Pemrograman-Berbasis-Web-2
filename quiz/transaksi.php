<?php
include "koneksi.php";
?>

<h2>Transaksi Kasir</h2>

<a href="index.php">Kembali</a>

<form method="POST" action="proses_transaksi.php">

    Nama Pelanggan:
    <input type="text" name="nama_pelanggan" required>

    <br><br>

    <table border="1" cellpadding="8" id="tabel">
        <tr>
            <th>Menu</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
            <th>Aksi</th>
        </tr>

        <tr>
            <td>
                <select name="menu_id[]" onchange="hitung(this)" required>
                    <option value="">Pilih Menu</option>

                    <?php
                    $data = mysqli_query($koneksi, "SELECT * FROM menu");

                    while ($d = mysqli_fetch_array($data)) {
                    ?>
                    <option value="<?php echo $d['id']; ?>"
                    data-harga="<?php echo $d['harga']; ?>">
                        <?php echo $d['nama_menu']; ?>
                    </option>
                    <?php } ?>

                </select>
            </td>

            <td><input type="number" name="harga[]" readonly></td>

            <td>
                <input type="number" name="jumlah[]" min="1"
                value="1" oninput="hitung(this)" required>
            </td>

            <td><input type="number" name="subtotal[]" readonly></td>

            <td><button type="button" onclick="hapus(this)">Hapus</button></td>
        </tr>
    </table>

    <br>

    <button type="button" onclick="tambahItem()">Tambah Item</button>

    <br><br>

    Total Bayar:
    <input type="number" id="total" readonly value="0">

    <br><br>

    <button type="submit" name="simpan">Simpan Transaksi</button>

</form>

<script>
function hitung(elemen) {
    var baris = elemen.parentElement.parentElement;

    var pilihan = baris.querySelector('select');
    var harga = pilihan.options[pilihan.selectedIndex].getAttribute('data-harga');

    if (harga == null) {
        harga = 0;
    }

    var jumlah = baris.querySelector('[name="jumlah[]"]').value;

    baris.querySelector('[name="harga[]"]').value = harga;

    var subtotal = harga * jumlah;

    baris.querySelector('[name="subtotal[]"]').value = subtotal;

    totalBayar();
}

function totalBayar() {
    var subtotal = document.getElementsByName('subtotal[]');
    var total = 0;

    for (var i = 0; i < subtotal.length; i++) {
        total += Number(subtotal[i].value);
    }

    document.getElementById('total').value = total;
}

function tambahItem() {
    var tabel = document.getElementById('tabel');
    var baris = tabel.rows[1].cloneNode(true);

    baris.querySelector('select').selectedIndex = 0;
    baris.querySelector('[name="harga[]"]').value = "";
    baris.querySelector('[name="jumlah[]"]').value = 1;
    baris.querySelector('[name="subtotal[]"]').value = "";

    tabel.appendChild(baris);
    totalBayar();
}

function hapus(tombol) {
    var tabel = document.getElementById('tabel');

    if (tabel.rows.length > 2) {
        tombol.parentElement.parentElement.remove();
        totalBayar();
    } else {
        alert("Minimal harus ada satu item!");
    }
}
</script>
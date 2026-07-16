<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

// Ambil ID Transaksi dari URL
if (!isset($_GET['id'])) {
    echo "ID Transaksi tidak ditemukan!";
    exit;
}
$id_transaksi = $_GET['id'];

// 1. Ambil data transaksi induk
$query_transaksi = "SELECT * FROM transaksi WHERE id_transaksi = '$id_transaksi'";
$result_transaksi = mysqli_query($koneksi, $query_transaksi);
$transaksi = mysqli_fetch_assoc($result_transaksi);

if (!$transaksi) {
    echo "Data transaksi tidak valid!";
    exit;
}

// 2. Ambil rincian produk yang dibeli pada transaksi ini
$query_detail = "SELECT detail_transaksi.*, produk.nama_produk, produk.harga 
                 FROM detail_transaksi 
                 JOIN produk ON detail_transaksi.id_produk = produk.id_produk 
                 WHERE detail_transaksi.id_transaksi = '$id_transaksi'";
$result_detail = mysqli_query($koneksi, $query_detail);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Struk #<?php echo $id_transaksi; ?></title>
    <style>
        /* Desain khusus struk belanja thermal (lebar kecil sekitar 58mm - 80mm) */
        body {
            font-family: 'Courier New', Courier, monospace; /* Font kasir klasik */
            font-size: 12px;
            width: 250px;
            margin: 10px auto;
            color: #000;
            background-color: #fff;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .divider { border-top: 1px dashed #000; margin: 8px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 3px 0; vertical-align: top; }
        .total-section td { font-weight: bold; }
        .btn-print {
            display: block;
            width: 100%;
            padding: 8px;
            background-color: #28a745;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 15px;
            font-family: Arial, sans-serif;
            font-weight: bold;
        }
        .btn-back {
            display: block;
            width: 100%;
            padding: 8px;
            background-color: #6c757d;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 5px;
            font-family: Arial, sans-serif;
        }

        /* Menyembunyikan tombol saat struk dicetak/print */
        @media print {
            .no-print {
                display: none;
            }
            body {
                width: 100%;
                margin: 0;
            }
        }
    </style>
</head>
<body>

    <div class="text-center">
        <h3 style="margin: 0;">KASIRKU</h3>
        <p style="margin: 5px 0 0 0; font-size: 11px;">Jl. Raya No. 123, Indonesia</p>
    </div>

    <div class="divider"></div>

    <!-- Informasi Struk -->
    <table>
        <tr>
            <td>No Nota:</td>
            <td class="text-right">#<?php echo $id_transaksi; ?></td>
        </tr>
        <tr>
            <td>Tanggal:</td>
            <td class="text-right"><?php echo date('d-m-Y H:i', strtotime($transaksi['tanggal_transaksi'])); ?></td>
        </tr>
        <tr>
            <td>Kasir:</td>
            <td class="text-right"><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></td>
        </tr>
    </table>

    <div class="divider"></div>

    <!-- Daftar Belanja -->
    <table>
        <?php 
        while ($item = mysqli_fetch_assoc($result_detail)) { 
        ?>
        <tr>
            <td colspan="2"><?php echo htmlspecialchars($item['nama_produk']); ?></td>
        </tr>
        <tr>
            <td style="font-size: 11px; padding-left: 10px;">
                <?php echo $item['jumlah']; ?> x Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?>
            </td>
            <td class="text-right">
                Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>
            </td>
        </tr>
        <?php } ?>
    </table>

    <div class="divider"></div>

    <!-- Total Bayar -->
    <table class="total-section">
        <tr>
            <td>TOTAL:</td>
            <td class="text-right">Rp <?php echo number_format($transaksi['total_bayar'], 0, ',', '.'); ?></td>
        </tr>
    </table>

    <div class="divider"></div>
    <div class="text-center" style="margin-top: 10px;">
        <p style="margin: 0;">-- Terima Kasih --</p>
        <p style="margin: 3px 0 0 0; font-size: 10px;">Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.</p>
    </div>

    <!-- Tombol navigasi aksi yang tidak akan ikut tercetak -->
    <div class="no-print">
        <a href="#" class="btn-print" onclick="window.print(); return false;">🖨️ Cetak Struk</a>
        <a href="transaksi.php" class="btn-back">⬅️ Kembali ke Kasir</a>
    </div>

    <!-- Script otomatis memicu dialog printer begitu halaman dimuat -->
    <script>
        window.onload = function() {
            window.print();
        }
    </script>

</body>
</html>
<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php");
    exit;
}
include 'config/koneksi.php';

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

// 2. Ambil rincian produk yang dibeli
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
    <link rel="icon" type="image/png" href="assets/image.png">
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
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

        @media print {
            .no-print { display: none; }
            body { width: 100%; margin: 0; }
        }
    </style>
</head>
<body>

    <div class="text-center">
        <h3 style="margin: 0;">KASIR PINTAR</h3>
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
            <td class="text-right"><?php echo htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Kasir'); ?></td>
        </tr>
    </table>

    <div class="divider"></div>

    <!-- Daftar Belanja -->
    <table>
        <?php 
        $subtotal_produk = 0; 
        while ($item = mysqli_fetch_assoc($result_detail)) { 
            $subtotal_produk += $item['subtotal'];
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

    <!-- Deklarasi Variabel Berdasarkan Kolom Database Anda -->
    <?php 
    $diskon = (int)($transaksi['diskon'] ?? 0);
    $pajak  = (int)($transaksi['pajak'] ?? 0);
    
    // Grand Total diambil dari kolom 'grand_total' di database Anda
    $grand_total = (int)($transaksi['grand_total'] ?? 0);
    if ($grand_total == 0) {
        $grand_total = $subtotal_produk - $diskon + $pajak;
    }

    // Berdasarkan tabel Anda, kolom 'total_bayar' adalah tempat menyimpan uang yang diserahkan pelanggan
    $bayar = (int)($transaksi['total_bayar'] ?? 0); 
    if ($bayar == 0) {
        $bayar = $grand_total; // Fallback jika kosong agar kembalian tidak mines aneh
    }
    
    $kembalian = $bayar - $grand_total;
    ?>

    <!-- Rincian Pembayaran -->
    <table style="width: 100%; font-size: 12px;">
        <tr>
            <td>Subtotal</td>
            <td class="text-right">Rp <?php echo number_format($subtotal_produk, 0, ',', '.'); ?></td>
        </tr>
        
        <?php if ($diskon > 0) { ?>
        <tr>
            <td>Diskon</td>
            <td class="text-right" style="color: red;">-Rp <?php echo number_format($diskon, 0, ',', '.'); ?></td>
        </tr>
        <?php } ?>
        
        <?php if ($pajak > 0) { ?>
        <tr>
            <td>PPN (11%)</td>
            <td class="text-right">Rp <?php echo number_format($pajak, 0, ',', '.'); ?></td>
        </tr>
        <?php } ?>
        
        <tr style="font-weight: bold; font-size: 13px; border-top: 1px dashed #000;">
            <td style="padding-top: 5px;">TOTAL AKHIR</td>
            <td class="text-right" style="padding-top: 5px;">Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></td>
        </tr>
        <tr>
            <td>Bayar</td>
            <td class="text-right">Rp <?php echo number_format($bayar, 0, ',', '.'); ?></td>
        </tr>
        <tr>
            <td>Kembalian</td>
            <td class="text-right">Rp <?php echo number_format(max(0, $kembalian), 0, ',', '.'); ?></td>
        </tr>
    </table>

    <div class="divider"></div>
    <div class="text-center" style="margin-top: 10px;">
        <p style="margin: 0;">-- Terima Kasih --</p>
        <p style="margin: 3px 0 0 0; font-size: 10px;">Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.</p>
    </div>

    <!-- Navigasi -->
    <div class="no-print">
        <a href="#" class="btn-print" onclick="window.print(); return false;">🖨️ Cetak Struk</a>
        <a href="transaksi.php" class="btn-back">⬅️ Kembali ke Kasir</a>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>

</body>
</html>
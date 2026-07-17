<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("Location: login.php");
    exit;
}
include 'config/koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: laporan.php");
    exit;
}

$id_transaksi = $_GET['id'];

// 1. Ambil data transaksi induk
$query_transaksi = "SELECT * FROM transaksi WHERE id_transaksi = '$id_transaksi'";
$result_transaksi = mysqli_query($koneksi, $query_transaksi);
$transaksi = mysqli_fetch_assoc($result_transaksi);

if (!$transaksi) {
    echo "Transaksi tidak ditemukan!";
    exit;
}

// 2. Ambil detail barang-barang yang dibeli dalam transaksi ini
$query_detail = "SELECT detail_transaksi.*, produk.nama_produk, produk.harga AS harga_satuan 
                 FROM detail_transaksi 
                 JOIN produk ON detail_transaksi.id_produk = produk.id_produk 
                 WHERE detail_transaksi.id_transaksi = '$id_transaksi'";
$result_detail = mysqli_query($koneksi, $query_detail);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi #<?php echo $id_transaksi; ?></title>
    <link rel="icon" type="image/png" href="assets/image.png">
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f6f9; }
        .container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 700px; margin: auto; }
        h2, h3 { margin-top: 0; color: #333; }
        .meta-info { background: #f8f9fa; padding: 15px; border-radius: 4px; margin-bottom: 20px; line-height: 1.6; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 12px; text-align: left; }
        th { background-color: #f8f9fa; }
        .btn { display: inline-block; padding: 10px 15px; text-decoration: none; border-radius: 4px; font-size: 14px; cursor: pointer; }
        .btn-secondary { background-color: #6c757d; color: white; }
        .btn-secondary:hover { background-color: #5a6268; }
        .total-row { font-weight: bold; background-color: #f8f9fa; }
    </style>
</head>
<body>

<div class="container">
    <h2>Rincian Item Transaksi</h2>
    
    <div class="meta-info">
        <strong>No. Nota:</strong> #<?php echo $transaksi['id_transaksi']; ?><br>
        <strong>Waktu Transaksi:</strong> <?php echo date('d-m-Y H:i:s', strtotime($transaksi['tanggal_transaksi'])); ?><br>
        <strong>Status Pembayaran:</strong> Lunas
    </div>

    <h3>Daftar Barang yang Dibeli:</h3>
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Produk</th>
                <th>Harga Satuan</th>
                <th width="15%">Jumlah (Qty)</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            while($item = mysqli_fetch_assoc($result_detail)) {
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($item['nama_produk']); ?></td>
                <td>Rp <?php echo number_format($item['harga_satuan'], 0, ',', '.'); ?></td>
                <td><?php echo $item['jumlah']; ?> pcs</td>
                <td>Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></td>
            </tr>
            <?php } ?>
            <tr class="total-row">
                <td colspan="4" style="text-align: right;">TOTAL BAYAR:</td>
                <td>Rp <?php echo number_format($transaksi['total_bayar'], 0, ',', '.'); ?></td>
            </tr>
        </tbody>
    </table>

    <br>
    <a href="laporan.php" class="btn btn-secondary">⬅️ Kembali ke Laporan</a>
</div>

</body>
</html>
<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("Location: login.php");
    exit;
}
include 'config/koneksi.php';

// Ambil semua data transaksi, diurutkan dari yang paling baru
$query = "SELECT * FROM transaksi ORDER BY tanggal_transaksi DESC";
$result = mysqli_query($koneksi, $query);

// Hitung total omzet pendapatan keseluruhan
$query_total = "SELECT SUM(total_bayar) AS total_pendapatan FROM transaksi";
$result_total = mysqli_query($koneksi, $query_total);
$row_total = mysqli_fetch_assoc($result_total);
$total_pendapatan = $row_total['total_pendapatan'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - Aplikasi Kasir</title>
    <!-- 🌟 TAMBAHKAN BARIS INI UNTUK MENGGANTI LOGO XAMPP -->
    <link rel="icon" type="image/png" href="assets/image.png">
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f6f9; }
        .container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; color: #333; }
        .btn { display: inline-block; padding: 8px 12px; text-decoration: none; border-radius: 4px; font-size: 14px; margin-bottom: 15px; }
        .btn-secondary { background-color: #6c757d; color: white; }
        .btn-secondary:hover { background-color: #5a6268; }
        .btn-info { background-color: #17a2b8; color: white; }
        .btn-info:hover { background-color: #138496; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 12px; text-align: left; }
        th { background-color: #f8f9fa; }
        tr:hover { background-color: #f1f1f1; }
        
        .omzet-box { background-color: #d4edda; color: #155724; padding: 15px; border-radius: 4px; border: 1px solid #c3e6cb; font-size: 18px; font-weight: bold; margin-bottom: 20px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Laporan Penjualan</h2>
    
    <a href="dashboard.php" class="btn btn-secondary">⬅️ Kembali ke Dashboard</a>

    <!-- Kotak Total Pendapatan -->
    <div class="omzet-box">
        💰 Total Pendapatan (Omzet): Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?>
    </div>

    <table>
        <thead>
            <tr>
                <th width="10%">No. Transaksi</th>
                <th>Tanggal & Waktu</th>
                <th>Total Belanja</th>
                <th width="15%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td>#<?php echo $row['id_transaksi']; ?></td>
                <td><?php echo date('d-m-Y H:i:s', strtotime($row['tanggal_transaksi'])); ?></td>
                <td>Rp <?php echo number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                <td>
                    <a href="laporan_detail.php?id=<?php echo $row['id_transaksi']; ?>" class="btn btn-info" style="margin-bottom:0; padding: 5px 10px;">🔍 Detail</a>
                    <a href="transaksi_cetak.php?id=<?php echo $row['id_transaksi']; ?>" target="_blank" class="btn btn-secondary" style="margin-bottom:0; padding: 5px 10px; background-color: #495057;">🖨️ Re-Cetak</a>
                </td>
            </tr>
            <?php 
                }
            } else {
                echo "<tr><td colspan='4' style='text-align:center;'>Belum ada transaksi yang tercatat.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
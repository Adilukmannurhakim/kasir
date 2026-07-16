<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

// Ambil data produk untuk pilihan di dropdown/select
$produk_query = mysqli_query($koneksi, "SELECT * FROM produk WHERE stok > 0 ORDER BY nama_produk ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Kasir - Aplikasi Kasir</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f6f9; }
        .container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .row { display: flex; gap: 20px; }
        .col-4 { width: 35%; }
        .col-8 { width: 65%; }
        h2, h3 { margin-top: 0; color: #333; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group select, .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .btn { display: inline-block; padding: 10px 15px; text-decoration: none; border-radius: 4px; cursor: pointer; border: none; font-size: 14px; }
        .btn-primary { background-color: #007bff; color: white; }
        .btn-success { background-color: #28a745; color: white; }
        .btn-secondary { background-color: #6c757d; color: white; }
        .btn-danger { background-color: #dc3545; color: white; padding: 5px 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 10px; text-align: left; }
        th { background-color: #f8f9fa; }
        .total-box { background: #e2e3e5; padding: 15px; border-radius: 4px; font-size: 18px; font-weight: bold; text-align: right; margin-top: 15px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Transaksi Baru</h2>
    <a href="dashboard.php" class="btn btn-secondary" style="margin-bottom: 20px;">⬅️ Kembali ke Dashboard</a>
    <hr>

    <div class="row">
        <!-- Bagian Input Barang (Kiri) -->
        <div class="col-4">
            <h3>Pilih Produk</h3>
            <form action="transaksi_keranjang.php" method="POST">
                <div class="form-group">
                    <label>Produk</label>
                    <select name="id_produk" required>
                        <option value="">-- Pilih Produk --</option>
                        <?php while ($prod = mysqli_fetch_assoc($produk_query)) { ?>
                            <option value="<?php echo $prod['id_produk']; ?>">
                                <?php echo htmlspecialchars($prod['nama_produk']); ?> - Rp <?php echo number_format($prod['harga'], 0, ',', '.'); ?> (Stok: <?php echo $prod['stok']; ?>)
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Jumlah Beli</label>
                    <input type="number" name="jumlah" value="1" min="1" required>
                </div>
                <button type="submit" name="tambah" class="btn btn-primary">➕ Tambahkan ke Keranjang</button>
            </form>
        </div>

        <!-- Bagian Keranjang Belanja (Kanan) -->
        <div class="col-8">
            <h3>Keranjang Belanja</h3>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $total_belanja = 0;
                    
                    // Cek apakah ada barang di keranjang session
                    if (isset($_SESSION['keranjang']) && !empty($_SESSION['keranjang'])) {
                        foreach ($_SESSION['keranjang'] as $key => $item) {
                            $subtotal = $item['harga'] * $item['jumlah'];
                            $total_belanja += $subtotal;
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($item['nama_produk']); ?></td>
                        <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                        <td><?php echo $item['jumlah']; ?></td>
                        <td>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                        <td>
                            <a href="transaksi_hapus_item.php?id=<?php echo $key; ?>" class="btn btn-danger">Batal</a>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center;'>Keranjang masih kosong. silakan pilih produk!</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

            <?php if ($total_belanja > 0) { ?>
                <div class="total-box">
                    Total Bayar: Rp <?php echo number_format($total_belanja, 0, ',', '.'); ?>
                </div>
                
                <!-- Form checkout untuk menyimpan ke database -->
                <form action="transaksi_proses.php" method="POST" style="margin-top: 15px; text-align: right;">
                    <input type="hidden" name="total_bayar" value="<?php echo $total_belanja; ?>">
                    <button type="submit" name="checkout" class="btn btn-success" onclick="return confirm('Proses transaksi ini?')">🛒 Selesaikan Transaksi (Checkout)</button>
                </form>
            <?php } ?>
        </div>
    </div>
</div>

</body>
</html>
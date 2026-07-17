<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php");
    exit;
}
include 'config/koneksi.php';

// Ambil data produk untuk pilihan di dropdown/select
$produk_query = mysqli_query($koneksi, "SELECT * FROM produk WHERE stok > 0 ORDER BY nama_produk ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Kasir - Aplikasi Kasir</title>
    <link rel="icon" type="image/png" href="assets/image.png">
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
            <form action="proses/transaksi_keranjang.php" method="POST">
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
                <button type="submit" name="tambah" class="btn btn-primary" style="width: 100%;">➕ Tambahkan ke Keranjang</button>
            </form>

            <?php
            // Hitung nilai total belanja di keranjang terlebih dahulu
            $total_belanja = 0;
            if (isset($_SESSION['keranjang']) && !empty($_SESSION['keranjang'])) {
                foreach ($_SESSION['keranjang'] as $item) {
                    $total_belanja += ($item['harga'] * $item['jumlah']);
                }
            }
            ?>

            <!-- Bagian Rincian Perhitungan Pembayaran (Sekarang dibungkus dalam form checkout) -->
            <?php if ($total_belanja > 0) { ?>
            <form action="proses/transaksi_proses.php" method="POST">
                <!-- Data kalkulasi pembayaran yang akan dikirim ke transaksi_proses.php -->
                <input type="hidden" name="subtotal" id="subtotal-val" value="<?php echo $total_belanja; ?>">
                <input type="hidden" name="pajak" id="pajak-val" value="0">
                <input type="hidden" name="grand_total" id="grand-total-val" value="<?php echo $total_belanja; ?>">
                <input type="hidden" name="total_bayar" value="<?php echo $total_belanja; ?>">

                <div class="payment-summary" style="background: #f8f9fa; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; margin-top: 20px;">
                    
                    <!-- Subtotal -->
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <span style="color: #6b7280; font-weight: 500;">Subtotal:</span>
                        <span id="subtotal-display" style="font-weight: 600; color: #1f2937;">Rp <?php echo number_format($total_belanja, 0, ',', '.'); ?></span>
                    </div>

                    <!-- Input Diskon -->
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <label for="diskon" style="color: #6b7280; font-weight: 500;">Diskon (Rp):</label>
                        <input type="number" name="diskon" id="diskon" value="0" min="0" oninput="hitungTotalAkhir()" style="width: 120px; padding: 8px; border: 1px solid #cbd5e1; border-radius: 6px; text-align: right;">
                    </div>

                    <!-- Opsi Pajak PPN -->
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <label style="color: #6b7280; font-weight: 500;">Kenakan PPN (11%):</label>
                        <select name="pilih_pajak" id="pilih_pajak" onchange="hitungTotalAkhir()" style="width: 120px; padding: 8px; border: 1px solid #cbd5e1; border-radius: 6px;">
                            <option value="0">Tanpa Pajak (0%)</option>
                            <option value="11">PPN (11%)</option>
                        </select>
                    </div>

                    <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 15px 0;">

                    <!-- Grand Total (Total Akhir) -->
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                        <span style="color: #1f2937; font-weight: 700; font-size: 14px;">Total Akhir:</span>
                        <span id="grand-total-display" style="font-weight: 800; color: #4f46e5; font-size: 18px;">Rp <?php echo number_format($total_belanja, 0, ',', '.'); ?></span>
                    </div>

                    <!-- Input Nominal Bayar -->
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <label for="bayar" style="color: #1f2937; font-weight: 600;">Bayar (Rp):</label>
                        <input type="number" name="bayar" id="bayar" required oninput="hitungKembalian()" style="width: 120px; padding: 8px; border: 1px solid #4f46e5; border-radius: 6px; text-align: right; font-weight: 700;">
                    </div>

                    <!-- Sisa Kembalian -->
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                        <span style="color: #6b7280; font-weight: 500;">Kembalian:</span>
                        <span id="kembalian-display" style="font-weight: 700; color: #10b981;">Rp 0</span>
                    </div>

                    <!-- Tombol Submit Checkout berada di dalam form ini -->
                    <button type="submit" name="checkout" class="btn btn-success" style="width: 100%; font-weight: bold;" onclick="return confirm('Proses transaksi ini?')">🛒 Selesaikan Transaksi</button>
                </div>
            </form>
            <?php } ?>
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
                    if (isset($_SESSION['keranjang']) && !empty($_SESSION['keranjang'])) {
                        foreach ($_SESSION['keranjang'] as $key => $item) {
                            $subtotal = $item['harga'] * $item['jumlah'];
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
                        echo "<tr><td colspan='6' style='text-align:center;'>Keranjang masih kosong, silakan pilih produk!</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

            <?php if ($total_belanja > 0) { ?>
                <div class="total-box">
                    Total Belanja: Rp <?php echo number_format($total_belanja, 0, ',', '.'); ?>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<script>
// Fungsi utama untuk menghitung total akhir setelah diskon & pajak
function hitungTotalAkhir() {
    let subtotal = parseInt(document.getElementById('subtotal-val').value) || 0;
    let diskon = parseInt(document.getElementById('diskon').value) || 0;
    
    // Validasi agar diskon tidak melebihi subtotal
    if (diskon > subtotal) {
        diskon = subtotal;
        document.getElementById('diskon').value = subtotal;
    }

    // Hitung DPP (Dasar Pengenaan Pajak) setelah dikurangi diskon
    let dpp = subtotal - diskon;

    // Ambil pilihan PPN (%)
    let persenPajak = parseInt(document.getElementById('pilih_pajak').value) || 0;
    
    // Hitung nominal PPN rupiah
    let nominalPajak = Math.round(dpp * (persenPajak / 100));

    // Hitung Grand Total (Total Akhir)
    let grandTotal = dpp + nominalPajak;

    // Masukkan ke input hidden untuk dikirim via form POST ke PHP
    document.getElementById('pajak-val').value = nominalPajak;
    document.getElementById('grand-total-val').value = grandTotal;

    // Tampilkan ke layar dengan format Rupiah yang rapi
    document.getElementById('grand-total-display').innerText = 'Rp ' + grandTotal.toLocaleString('id-ID');
    
    // Hitung kembalian ulang
    hitungKembalian();
}

// Fungsi menghitung kembalian uang pelanggan
function hitungKembalian() {
    let grandTotal = parseInt(document.getElementById('grand-total-val').value) || 0;
    let bayar = parseInt(document.getElementById('bayar').value) || 0;
    let kembalian = bayar - grandTotal;

    let kembalianDisplay = document.getElementById('kembalian-display');
    if (kembalian < 0) {
        kembalianDisplay.innerText = 'Uang Kurang';
        kembalianDisplay.style.color = '#ef4444';
    } else {
        kembalianDisplay.innerText = 'Rp ' + kembalian.toLocaleString('id-ID');
        kembalianDisplay.style.color = '#10b981';
    }
}

// Jalankan kalkulasi begitu halaman selesai dimuat agar sinkron dengan data PHP
window.onload = function() {
    hitungTotalAkhir();
};
</script>

</body>
</html>
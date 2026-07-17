<?php
session_start();
// Proteksi halaman: Jika tidak ada session 'status' login, tendang balik ke login.php
if ($_SESSION['status'] != "login") {
    header("Location: login.php");
    exit;
}
// 2. Cek apakah rolenya admin. Jika bukan, tendang kembali ke dashboard
if ($_SESSION['role'] != "admin") {
    echo "<script>
            alert('Akses Ditolak! Anda tidak memiliki izin untuk mengakses halaman ini.');
            window.location='dashboard.php';
          </script>";
    exit;
}

include '../config/koneksi.php';
// ... sisa kode ke bawah tetap sama ...
// Ambil semua data produk dari database, diurutkan dari yang terbaru dimasukkan
$query = "SELECT * FROM produk ORDER BY id_produk DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Aplikasi Kasir</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f6f9; }
        .container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; color: #333; }
        .btn { display: inline-block; padding: 8px 12px; text-decoration: none; border-radius: 4px; font-size: 14px; margin-bottom: 15px; }
        .btn-primary { background-color: #007bff; color: white; }
        .btn-primary:hover { background-color: #0056b3; }
        .btn-secondary { background-color: #6c757d; color: white; }
        .btn-secondary:hover { background-color: #5a6268; }
        .btn-warning { background-color: #ffc107; color: black; }
        .btn-warning:hover { background-color: #e0a800; }
        .btn-danger { background-color: #dc3545; color: white; }
        .btn-danger:hover { background-color: #bd2130; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 12px; text-align: left; }
        th { background-color: #f8f9fa; }
        tr:hover { background-color: #f1f1f1; }
    </style>
</head>
<body>

<div class="container">
    <h2>Daftar Produk Kasir</h2>
    
    <!-- Navigasi tombol -->
    <a href="../dashboard.php" class="btn btn-secondary">⬅️ Kembali ke Dashboard</a>
    <a href="produk_tambah.php" class="btn btn-primary">➕ Tambah Produk Baru</a>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Produk</th>
                <th width="20%">Harga</th>
                <th width="15%">Stok</th>
                <th width="20%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            // Jika ada data produk di database, tampilkan baris demi baris
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($row['nama_produk']); ?></td>
                <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                <td><?php echo $row['stok']; ?> pcs</td>
                <td>
                    <!-- Link edit dan hapus membawa ID produk unik masing-masing -->
                    <a href="produk_edit.php?id=<?php echo $row['id_produk']; ?>" class="btn btn-warning" style="margin-bottom:0; padding: 5px 10px;">Edit</a>
                    <a href="produk_hapus.php?id=<?php echo $row['id_produk']; ?>" class="btn btn-danger" style="margin-bottom:0; padding: 5px 10px;" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">Hapus</a>
                </td>
            </tr>
            <?php 
                }
            } else {
                // Tampilan jika database kamu masih kosong
                echo "<tr><td colspan='5' style='text-align:center;'>Belum ada data produk. Silakan tambah produk baru!</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
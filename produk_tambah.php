<?php
session_start();
// Proteksi halaman
if ($_SESSION['status'] != "login") {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

// Cek apakah form sudah disubmit
if (isset($_POST['submit'])) {
    $nama_produk = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    // Query untuk memasukkan data ke tabel produk
    $query = "INSERT INTO produk (nama_produk, harga, stok) VALUES ('$nama_produk', '$harga', '$stok')";
    
    if (mysqli_query($koneksi, $query)) {
        // Jika sukses, kembali ke halaman daftar produk
        header("Location: produk.php");
        exit;
    } else {
        echo "Gagal menambah data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Aplikasi Kasir</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f6f9; }
        .form-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 500px; margin: auto; }
        h2 { margin-top: 0; color: #333; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; color: #555; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .btn { display: inline-block; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; color: white; text-decoration: none; font-size: 14px; }
        .btn-primary { background-color: #007bff; }
        .btn-primary:hover { background-color: #0056b3; }
        .btn-secondary { background-color: #6c757d; }
        .btn-secondary:hover { background-color: #5a6268; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Tambah Produk Baru</h2>
    <form action="" method="POST">
        <div class="form-group">
            <label for="nama_produk">Nama Produk</label>
            <input type="text" id="nama_produk" name="nama_produk" required autocomplete="off">
        </div>
        <div class="form-group">
            <label for="harga">Harga (Rp)</label>
            <input type="number" id="harga" name="harga" min="0" required>
        </div>
        <div class="form-group">
            <label for="stok">Stok Awal</label>
            <input type="number" id="stok" name="stok" min="0" required>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">💾 Simpan Produk</button>
        <a href="produk.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

</body>
</html>
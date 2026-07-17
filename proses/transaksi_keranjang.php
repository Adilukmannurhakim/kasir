<?php
session_start();
include '../config/koneksi.php';

if (isset($_POST['tambah'])) {
    $id_produk = $_POST['id_produk'];
    $jumlah = $_POST['jumlah'];

    // Ambil detail produk dari database
    $query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk = '$id_produk'");
    $produk = mysqli_fetch_assoc($query);

    if ($produk) {
        // Validasi: Apakah stok mencukupi?
        if ($produk['stok'] < $jumlah) {
            echo "<script>alert('Stok tidak mencukupi! Stok saat ini: " . $produk['stok'] . "'); window.location='transaksi.php';</script>";
            exit;
        }

        // Inisialisasi keranjang jika belum ada
        if (!isset($_SESSION['keranjang'])) {
            $_SESSION['keranjang'] = [];
        }

        // Jika produk sudah ada di keranjang, akumulasikan jumlahnya
        if (isset($_SESSION['keranjang'][$id_produk])) {
            // Validasi lagi agar gabungan jumlah lama + baru tidak melebihi stok
            if (($_SESSION['keranjang'][$id_produk]['jumlah'] + $jumlah) > $produk['stok']) {
                echo "<script>alert('Stok tidak mencukupi jika ditambahkan lagi!'); window.location='transaksi.php';</script>";
                exit;
            }
            $_SESSION['keranjang'][$id_produk]['jumlah'] += $jumlah;
        } else {
            // Jika produk baru pertama dimasukkan ke keranjang
            $_SESSION['keranjang'][$id_produk] = [
                'nama_produk' => $produk['nama_produk'],
                'harga' => $produk['harga'],
                'jumlah' => $jumlah
            ];
        }
    }
    
    header("Location: ../transaksi.php");
    exit;
}
?>
<?php
session_start();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Hapus data berdasarkan ID produk di dalam session keranjang
    unset($_SESSION['keranjang'][$id]);
}

header("Location: ../transaksi.php");
exit;
?>
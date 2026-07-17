<?php
session_start();
include '../config/koneksi.php';

if (isset($_POST['checkout'])) {
    // 1. Tangkap semua data dari form transaksi.php
    // Petakan nilai agar sesuai dengan nama kolom di database Anda
    $diskon      = isset($_POST['diskon']) ? (int)$_POST['diskon'] : 0;
    $pajak       = isset($_POST['pajak']) ? (int)$_POST['pajak'] : 0;
    $grand_total = isset($_POST['grand_total']) ? (int)$_POST['grand_total'] : 0;
    $bayar       = isset($_POST['bayar']) ? (int)$_POST['bayar'] : 0; // Uang yang diserahkan pembeli
    $tanggal     = date('Y-m-d H:i:s');
    
    // Nilai id_pelanggan di-set NULL jika tidak ada sistem pelanggan aktif
    $id_pelanggan = "NULL"; 

    // 2. Simpan ke database sesuai dengan kolom tabel 'transaksi' Anda
    // Uang yang dibayar pelanggan masuk ke kolom 'total_bayar'
    $query_transaksi = "INSERT INTO transaksi (tanggal_transaksi, id_pelanggan, total_bayar, diskon, pajak, grand_total) 
                        VALUES ('$tanggal', $id_pelanggan, '$bayar', '$diskon', '$pajak', '$grand_total')";
    
    $insert_transaksi = mysqli_query($koneksi, $query_transaksi);

    if ($insert_transaksi) {
        $id_transaksi_baru = mysqli_insert_id($koneksi); // Ambil ID transaksi otomatis yang baru saja dibuat

        // 3. Simpan rincian produk dari session keranjang ke tabel detail_transaksi
        if (isset($_SESSION['keranjang']) && !empty($_SESSION['keranjang'])) {
            foreach ($_SESSION['keranjang'] as $id_produk => $item) {
                $jumlah = (int)$item['jumlah'];
                $harga = (int)$item['harga'];
                $subtotal_item = $harga * $jumlah;

                $query_detail = "INSERT INTO detail_transaksi (id_transaksi, id_produk, jumlah, subtotal) 
                                 VALUES ('$id_transaksi_baru', '$id_produk', '$jumlah', '$subtotal_item')";
                mysqli_query($koneksi, $query_detail);

                // Potong stok produk di database
                $query_update_stok = "UPDATE produk SET stok = stok - $jumlah WHERE id_produk = '$id_produk'";
                mysqli_query($koneksi, $query_update_stok);
            }
        }

        // 4. Kosongkan keranjang belanja setelah berhasil checkout
        unset($_SESSION['keranjang']);

        // 5. Alihkan langsung ke halaman cetak struk
        echo "<script>
                alert('Transaksi Berhasil Selesai!');
                window.location='../transaksi_cetak.php?id=" . $id_transaksi_baru . "';
              </script>";
        exit;
    } else {
        echo "Gagal menyimpan transaksi: " . mysqli_error($koneksi);
    }
}
?>
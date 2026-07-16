<?php
session_start();
include 'koneksi.php';

if (isset($_POST['checkout'])) {
    $total_bayar = $_POST['total_bayar'];

    // 1. Simpan data ke tabel transaksi induk
    $query_transaksi = "INSERT INTO transaksi (total_bayar) VALUES ('$total_bayar')";
    $insert_transaksi = mysqli_query($koneksi, $query_transaksi);

    if ($insert_transaksi) {
        // Ambil ID Transaksi yang barusan masuk secara otomatis (AUTO_INCREMENT)
        $id_transaksi_baru = mysqli_insert_id($koneksi);

        // 2. Ambil barang-barang dari keranjang session
        foreach ($_SESSION['keranjang'] as $id_produk => $item) {
            $jumlah = $item['jumlah'];
            $subtotal = $item['harga'] * $jumlah;

            // 3. Masukkan item ke tabel detail_transaksi
            $query_detail = "INSERT INTO detail_transaksi (id_transaksi, id_produk, jumlah, subtotal) 
                             VALUES ('$id_transaksi_baru', '$id_produk', '$jumlah', '$subtotal')";
            mysqli_query($koneksi, $query_detail);

            // 4. Update/Kurangi stok produk secara otomatis di database
            $query_update_stok = "UPDATE produk SET stok = stok - $jumlah WHERE id_produk = '$id_produk'";
            mysqli_query($koneksi, $query_update_stok);
        }

        // 5. Kosongkan keranjang karena transaksi sudah selesai
        unset($_SESSION['keranjang']);

        // Tampilkan notifikasi sukses dan langsung arahkan ke cetak struk (opsional/sederhana)
        // Arahkan langsung ke halaman cetak struk dengan membawa ID transaksi yang baru dibuat
        echo "<script>
                alert('Transaksi Berhasil Selesai!');
                window.location='transaksi_cetak.php?id=" . $id_transaksi_baru . "';
              </script>";
        exit;
    } else {
        echo "Transaksi Gagal: " . mysqli_error($koneksi);
    }
}
?>
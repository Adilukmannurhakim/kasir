<?php
session_start();
// PERBAIKAN 1: Memperbaiki typo path mundur satu folder menuju config/koneksi.php
include '../config/koneksi.php'; 

// PERBAIKAN 2: Mengubah pengecekan $_POST agar mendeteksi pengiriman form secara umum (atau tombol login)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Ambil data dari form dan bersihkan
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    // Cari user berdasarkan username
    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Verifikasi password (menggunakan password_verify untuk keamanan hash)
        if (password_verify($password, $row['password'])) {
            // Jika benar, buat session login
            $_SESSION['id_user'] = $row['id_user'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            $_SESSION['role'] = $row['role']; // 🌟 TAMBAHKAN BARIS INI (sesuaikan nama kolom database: 'role' atau 'level')
            $_SESSION['status'] = "login";

            // Alihkan mundur ke halaman dashboard di folder root
            header("Location: ../dashboard.php");
            exit;
        }
    }
    
    // Jika username tidak ditemukan atau password salah, kembalikan ke login di root
    header("Location: ../login.php?pesan=gagal");
    exit;
} else {
    // Jika halaman diakses langsung tanpa POST, kembalikan ke login
    header("Location: ../login.php");
    exit;
}
?>
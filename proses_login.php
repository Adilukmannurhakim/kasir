<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    // Ambil data dari form dan bersihkan untuk menghindari SQL Injection dasar
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    // Cari user berdasarkan username
    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Verifikasi password yang diinput dengan password hash di database
        if (password_verify($password, $row['password'])) {
            // Jika benar, buat session untuk menandai user sudah login
            $_SESSION['id_user'] = $row['id_user'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            $_SESSION['status'] = "login";

            // Alihkan ke halaman dashboard
            header("Location: dashboard.php");
            exit;
        }
    }
    
    // Jika gagal, kembalikan ke login.php dengan pesan error
    header("Location: login.php?pesan=gagal");
    exit;
}
?>
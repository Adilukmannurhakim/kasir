<?php
include 'config/koneksi.php';

// Menghapus data user lama agar bersih
mysqli_query($koneksi, "TRUNCATE TABLE users");

$username = 'admin';
$nama_lengkap = 'Kasir Utama';

// Membuat hash password 'admin123' secara otomatis lewat sistem PHP
$password_asli = 'admin123';
$password_hash = password_hash($password_asli, PASSWORD_DEFAULT);

// Masukkan ke database
$query = "INSERT INTO users (username, password, nama_lengkap) VALUES ('$username', '$password_hash', '$nama_lengkap')";
$input = mysqli_query($koneksi, $query);

if ($input) {
    echo "<h3>Akun berhasil dibuat dengan sempurna!</h3>";
    echo "<b>Username:</b> " . $username . "<br>";
    echo "<b>Password:</b> " . $password_asli . "<br><br>";
    echo "<a href='login.php'>Klik di sini untuk mencoba Login</a>";
} else {
    echo "Gagal membuat akun: " . mysqli_error($koneksi);
}
?>
<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit;
}

include '../config/koneksi.php';

$id = $_GET['id'];

// Cegah admin menghapus dirinya sendiri saat aktif
if ($id == $_SESSION['id_user']) {
    echo "<script>alert('Anda tidak bisa menghapus akun Anda sendiri yang sedang aktif!'); window.location='user.php';</script>";
    exit;
}

$delete = mysqli_query($koneksi, "DELETE FROM users WHERE id_user = '$id'");

if ($delete) {
    echo "<script>alert('User berhasil dihapus!'); window.location='user.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus user.'); window.location='user.php';</script>";
}
?>
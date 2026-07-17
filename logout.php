<?php
session_start();
session_unset();
// Hapus semua data session
session_destroy();

// Alihkan kembali ke halaman login
header("Location: login.php");
exit;
?>
<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit;
}

include '../config/koneksi.php';

$error = "";
$success = "";

if (isset($_POST['simpan'])) {
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $username     = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password     = $_POST['password'];
    $role         = $_POST['role'];

    // Enkripsi password agar aman
    $password_secured = password_hash($password, PASSWORD_BCRYPT);

    // Cek apakah username sudah dipakai
    $cek_username = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek_username) > 0) {
        $error = "Username sudah terdaftar! Gunakan username lain.";
    } else {
        // Simpan ke database
        $insert = mysqli_query($koneksi, "INSERT INTO users (nama_lengkap, username, password, role) VALUES ('$nama_lengkap', '$username', '$password_secured', '$role')");
        if ($insert) {
            $success = "User baru berhasil ditambahkan!";
        } else {
            $error = "Gagal menyimpan data ke database.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah User Baru</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; padding: 40px; display: flex; justify-content: center; }
        .form-card { background: white; padding: 40px; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); width: 100%; max-width: 500px; }
        h2 { margin-bottom: 25px; font-weight: 700; color: #1f2937; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 500; font-size: 14px; color: #4b5563; }
        input, select { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; font-size: 14px; }
        input:focus, select:focus { outline: none; border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }
        .btn-group { display: flex; gap: 10px; margin-top: 30px; }
        .btn { padding: 12px 20px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; text-decoration: none; text-align: center; font-size: 14px; }
        .btn-primary { background: #4f46e5; color: white; flex: 2; }
        .btn-secondary { background: #e2e8f0; color: #475569; flex: 1; }
        .alert { padding: 12px; border-radius: 8px; font-size: 14px; margin-bottom: 20px; text-align: center; }
        .alert-error { background: #fee2e2; color: #ef4444; border: 1px solid #fca5a5; }
        .alert-success { background: #d1fae5; color: #10b981; border: 1px solid #a7f3d0; }
    </style>
</head>
<body>

<div class="form-card">
    <h2>Tambah User Baru</h2>

    <?php if ($error) { echo "<div class='alert alert-error'>⚠️ $error</div>"; } ?>
    <?php if ($success) { echo "<div class='alert alert-success'>✅ $success <a href='user.php'>Lihat Semua User</a></div>"; } ?>

    <form action="" method="POST">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" required placeholder="Contoh: Budi Santoso">
        </div>
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required placeholder="Contoh: budi99" autocomplete="off">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required placeholder="Masukkan password akun">
        </div>
        <div class="form-group">
            <label>Hak Akses (Role)</label>
            <select name="role" required>
                <option value="kasir">Kasir</option>
                <option value="admin">Admin</option>
            </select>
        </div>

        <div class="btn-group">
            <a href="user.php" class="btn btn-secondary">Batal</a>
            <button type="submit" name="simpan" class="btn btn-primary">Simpan User</button>
        </div>
    </form>
</div>

</body>
</html>
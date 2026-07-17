<?php
session_start();

// Proteksi halaman (Hanya Admin)
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php");
    exit;
}
if ($_SESSION['role'] != "admin") {
    echo "<script>alert('Akses Ditolak!'); window.location='dashboard.php';</script>";
    exit;
}

include '../config/koneksi.php';

// Ambil data semua user
$query = mysqli_query($koneksi, "SELECT * FROM users ORDER BY role ASC, nama_lengkap ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User - Aplikasi Kasir</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4f46e5;
            --success: #10b981;
            --danger: #ef4444;
            --text-dark: #1f2937;
            --bg-body: #f8fafc;
            --card-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-dark);
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 20px 30px;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            margin-bottom: 24px;
        }

        .header h1 { font-size: 22px; font-weight: 700; }
        
        .btn-back {
            text-decoration: none;
            color: #4b5563;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Main Card Table */
        .card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn-add {
            background-color: var(--primary);
            color: white;
            padding: 10px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }

        .btn-add:hover { background-color: #4338ca; }

        /* Table Style */
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background-color: #f1f5f9;
            color: #475569;
            font-weight: 600;
            font-size: 13px;
            padding: 14px;
            text-transform: uppercase;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        /* Badge Role */
        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: capitalize;
            display: inline-block;
        }

        .badge-admin { background-color: #e0e7ff; color: var(--primary); }
        .badge-kasir { background-color: #ecfdf5; color: var(--success); }

        /* Action Buttons */
        .btn-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-edit { background-color: #fef3c7; color: #d97706; }
        .btn-edit:hover { background-color: #fde68a; }
        .btn-delete { background-color: #fee2e2; color: var(--danger); margin-left: 5px; }
        .btn-delete:hover { background-color: #fca5a5; }
    </style>
</head>
<body>

<div class="container">
    
    <div class="header">
        <div>
            <h1>Kelola Petugas / User</h1>
            <p style="color: #6b7280; font-size: 14px; margin-top: 4px;">Atur daftar kasir dan administrator aplikasi</p>
        </div>
        <a href="../dashboard.php" class="btn-back">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 style="font-size: 16px; font-weight: 700;">Daftar Akun Aktif</h3>
            <a href="user_tambah.php" class="btn-add">
                <i class="fa-solid fa-user-plus"></i> Tambah User Baru
            </a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>Hak Akses (Role)</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                while($row = mysqli_fetch_assoc($query)) { 
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td style="font-weight: 600;"><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td>
                        <span class="badge <?php echo ($row['role'] == 'admin') ? 'badge-admin' : 'badge-kasir'; ?>">
                            <?php echo $row['role']; ?>
                        </span>
                    </td>
                    <td style="text-align: center;">
                        <a href="user_edit.php?id=<?php echo $row['id_user']; ?>" class="btn-action btn-edit" title="Edit">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <!-- Mencegah admin menghapus akunnya sendiri yang sedang login -->
                        <?php if ($row['id_user'] != $_SESSION['id_user']) { ?>
                        <a href="user_hapus.php?id=<?php echo $row['id_user']; ?>" class="btn-action btn-delete" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
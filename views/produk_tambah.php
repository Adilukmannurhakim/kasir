<?php
session_start();
// Pastikan hanya user yang sudah login yang bisa mengakses
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../login.php");
    exit;
}

// Hubungkan ke koneksi database (mundur satu tingkat ke folder config)
include '../config/koneksi.php';

// Proses simpan data ketika form disubmit
$pesan = "";
if (isset($_POST['simpan'])) {
    $nama_produk = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $harga       = (int)$_POST['harga'];
    $stok        = (int)$_POST['stok'];

    // Validasi sederhana
    if (!empty($nama_produk) && $harga > 0 && $stok >= 0) {
        $query = "INSERT INTO produk (nama_produk, harga, stok) VALUES ('$nama_produk', '$harga', '$stok')";
        if (mysqli_query($koneksi, $query)) {
            echo "<script>
                    alert('Produk berhasil ditambahkan!');
                    window.location='produk.php';
                  </script>";
            exit;
        } else {
            $pesan = "<div class='alert alert-danger'>Gagal menambahkan produk: " . mysqli_error($koneksi) . "</div>";
        }
    } else {
        $pesan = "<div class='alert alert-warning'>Mohon isi semua data dengan benar!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Aplikasi Kasir</title>
    <!-- Ganti logo XAMPP dengan favicon kustom -->
    <link rel="icon" type="image/png" href="../assets/logo-kasir.png">
    <!-- FontAwesome untuk Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --background: #f8fafc;
            --card-bg: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: var(--background);
            color: var(--text-main);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 500px;
        }

        .card {
            background: var(--card-bg);
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
            padding: 30px;
            transition: transform 0.2s ease;
        }

        .card-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .card-header .icon-box {
            width: 60px;
            height: 60px;
            background: #eeebff;
            color: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin: 0 auto 15px auto;
        }

        .card-header h2 {
            font-size: 22px;
            font-weight: 700;
            color: var(--text-main);
        }

        .card-header p {
            font-size: 14px;
            color: var(--text-muted);
            margin-top: 5px;
        }

        /* Form Styling */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-main);
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper i {
            position: absolute;
            left: 14px;
            color: var(--text-muted);
            font-size: 16px;
        }

        .form-control {
            width: 100%;
            padding: 12px 14px 12px 40px;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            font-size: 15px;
            color: var(--text-main);
            background-color: #f8fafc;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        /* Alerts */
        .alert {
            padding: 12px 15px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .alert-danger { background: #fef2f2; color: var(--danger); border: 1px solid #fecaca; }
        .alert-warning { background: #fffbeb; color: var(--warning); border: 1px solid #fef3c7; }

        /* Button Group */
        .btn-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            padding: 12px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
        }

        .btn-secondary {
            background-color: #f1f5f9;
            color: var(--text-muted);
            border: 1px solid var(--border-color);
        }

        .btn-secondary:hover {
            background-color: #e2e8f0;
            color: var(--text-main);
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="card">
            
            <div class="card-header">
                <div class="icon-box">
                    <i class="fa-solid fa-box-open"></i>
                </div>
                <h2>Tambah Produk Baru</h2>
                <p>Masukkan rincian data produk secara akurat</p>
            </div>

            <!-- Tampilkan Pesan Error/Sukses jika ada -->
            <?php echo $pesan; ?>

            <form action="" method="POST">
                
                <!-- Input Nama Produk -->
                <div class="form-group">
                    <label for="nama_produk">Nama Produk / Barang</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-tag"></i>
                        <input type="text" name="nama_produk" id="nama_produk" class="form-control" placeholder="Contoh: Besi Beton 8mm" required autocomplete="off">
                    </div>
                </div>

                <!-- Input Harga -->
                <div class="form-group">
                    <label for="harga">Harga Jual (Rp)</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-rupiah-sign"></i>
                        <input type="number" name="harga" id="harga" class="form-control" placeholder="Contoh: 45000" min="100" required>
                    </div>
                </div>

                <!-- Input Stok -->
                <div class="form-group">
                    <label for="stok">Jumlah Stok Awal</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-boxes-stacked"></i>
                        <input type="number" name="stok" id="stok" class="form-control" placeholder="Contoh: 150" min="0" required>
                    </div>
                </div>

                <!-- Tombol Navigasi -->
                <div class="btn-group">
                    <a href="produk.php" class="btn btn-secondary">
                        <i class="fa-solid fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" name="simpan" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>

</body>
</html>
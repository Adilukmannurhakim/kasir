<?php
session_start();

// Proteksi halaman
if ($_SESSION['status'] != "login") {
    header("Location: login.php");
    exit;
}

include 'config/koneksi.php';

// --- 1. AMBIL DATA UNTUK GRAFIK (7 Hari Terakhir) ---
$tanggal_list = [];
for ($i = 6; $i >= 0; $i--) {
    $tgl = date('Y-m-d', strtotime("-$i days"));
    $tanggal_list[$tgl] = 0; 
}

$query_grafik = "SELECT DATE(tanggal_transaksi) AS tgl, SUM(total_bayar) AS total 
                 FROM transaksi 
                 WHERE tanggal_transaksi >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
                 GROUP BY DATE(tanggal_transaksi)";
$result_grafik = mysqli_query($koneksi, $query_grafik);

if ($result_grafik) {
    while ($row = mysqli_fetch_assoc($result_grafik)) {
        $tanggal_list[$row['tgl']] = (int)$row['total'];
    }
}

$labels_json = json_encode(array_map(function($tgl) {
    return date('d M', strtotime($tgl));
}, array_keys($tanggal_list)));

$data_json = json_encode(array_values($tanggal_list));

// --- 2. AMBIL DATA UNTUK WIDGET STATISTIK ---
// Total Pendapatan Hari Ini
$hari_ini = date('Y-m-d');
$q_omzet_today = mysqli_query($koneksi, "SELECT SUM(total_bayar) AS total FROM transaksi WHERE DATE(tanggal_transaksi) = '$hari_ini'");
$r_omzet_today = mysqli_fetch_assoc($q_omzet_today);
$omzet_hari_ini = $r_omzet_today['total'] ?? 0;

// Total Produk Aktif
$q_produk = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM produk");
$r_produk = mysqli_fetch_assoc($q_produk);
$total_produk = $r_produk['total'] ?? 0;

// Total Transaksi Hari Ini
$q_trans_today = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM transaksi WHERE DATE(tanggal_transaksi) = '$hari_ini'");
$r_trans_today = mysqli_fetch_assoc($q_trans_today);
$transaksi_hari_ini = $r_trans_today['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Aplikasi Kasir Modern</title>
    
    <!-- Google Fonts & Font Awesome Icons -->
    <link rel="icon" type="image/png" href="assets/image.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        /* CSS Reset & Variabel Warna Modern */
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --success: #10b981;
            --info: #06b6d4;
            --danger: #ef4444;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --bg-body: #f8fafc;
            --card-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            --transition: all 0.3s ease;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-dark);
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Header Area */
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

        .header h1 {
            font-size: 22px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .header p {
            font-size: 14px;
            color: var(--text-light);
            margin-top: 4px;
        }

        .btn-logout {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            background-color: #fee2e2;
            color: var(--danger);
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            transition: var(--transition);
        }

        .btn-logout:hover {
            background-color: var(--danger);
            color: white;
        }

        /* Grid Statistik & Menu */
        .grid-layout {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }

        /* Style Kartu Informasi Statis */
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .stat-info h4 {
            font-size: 13px;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        .stat-info p {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .bg-success-light { background: #d1fae5; color: var(--success); }
        .bg-info-light { background: #ecfeff; color: var(--info); }
        .bg-primary-light { background: #e0e7ff; color: var(--primary); }

        /* Menu Navigasi Baru berupa Kartu */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .menu-card {
            background: white;
            padding: 24px;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            text-decoration: none;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 20px;
            border: 1px solid transparent;
            transition: var(--transition);
        }

        .menu-card:hover {
            transform: translateY(-5px);
            border-color: rgba(79, 70, 229, 0.2);
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.08);
        }

        .menu-icon-wrapper {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            transition: var(--transition);
        }

        /* Custom menu theme */
        .menu-card.produk .menu-icon-wrapper { background: #eff6ff; color: #2563eb; }
        .menu-card.transaksi .menu-icon-wrapper { background: #ecfdf5; color: var(--success); }
        .menu-card.laporan .menu-icon-wrapper { background: #f0fdfa; color: var(--info); }

        .menu-card:hover.produk .menu-icon-wrapper { background: #2563eb; color: white; }
        .menu-card:hover.transaksi .menu-icon-wrapper { background: var(--success); color: white; }
        .menu-card:hover.laporan .menu-icon-wrapper { background: var(--info); color: white; }

        .menu-text h3 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 4px;
            color: #111827;
        }

        .menu-text p {
            font-size: 13px;
            color: var(--text-light);
        }

        /* Container Grafik */
        .chart-card {
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .chart-header h3 {
            font-size: 16px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chart-header h3 i {
            color: var(--primary);
        }
    </style>
</head>
<body>

<div class="container">
    
    <!-- 1. Header Area -->
    <div class="header">
        <div>
            <h1>Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>! 👋</h1>
            <p>Aplikasi Kasir Toko — Akses diotorisasi sebagai Kasir Utama.</p>
        </div>
        <a href="logout.php" class="btn-logout">
            <i class="fa-solid fa-right-from-bracket"></i> Keluar
        </a>
    </div>

    <!-- 2. Ringkasan Statistik Hari Ini -->
    <div class="grid-layout">
        <!-- Omzet Hari Ini -->
        <div class="stat-card">
            <div class="stat-info">
                <h4>Omzet Hari Ini</h4>
                <p>Rp <?php echo number_format($omzet_hari_ini, 0, ',', '.'); ?></p>
            </div>
            <div class="stat-icon bg-success-light">
                <i class="fa-solid fa-coins"></i>
            </div>
        </div>

        <!-- Jumlah Transaksi Hari Ini -->
        <div class="stat-card">
            <div class="stat-info">
                <h4>Transaksi Hari Ini</h4>
                <p><?php echo $transaksi_hari_ini; ?> Transaksi</p>
            </div>
            <div class="stat-icon bg-info-light">
                <i class="fa-solid fa-receipt"></i>
            </div>
        </div>

        <!-- Total Item Produk -->
        <div class="stat-card">
            <div class="stat-info">
                <h4>Total Varian Produk</h4>
                <p><?php echo $total_produk; ?> Item</p>
            </div>
            <div class="stat-icon bg-primary-light">
                <i class="fa-solid fa-box-open"></i>
            </div>
        </div>
    </div>
    <!-- 3. Navigasi Menu Utama -->
    <div class="menu-grid">
        
        <!-- Menu Kelola User (Hanya muncul jika yang login adalah Admin) -->
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') { ?>
        <a href="views/user.php" class="menu-card" style="border-left: 4px solid var(--primary);">
            <div class="menu-icon-wrapper" style="background: #e0e7ff; color: var(--primary);">
                <i class="fa-solid fa-users-gear"></i>
            </div>
            <div class="menu-text">
                <h3>Kelola User</h3>
                <p>Atur akun Kasir & Administrator</p>
            </div>
        </a>
        <?php } ?>

        <!-- ... Menu Produk, Transaksi, dan Laporan tetap seperti kemarin ... -->
         <!-- 🌟 MENU KELOLA PRODUK (Sudah diarahkan ke folder views/) -->
        <a href="views/produk.php" class="menu-card" style="border-left: 4px solid #f59e0b;">
            <div class="menu-icon-wrapper" style="background: #fef3c7; color: #d97706;">
                <i class="fa-solid fa-box"></i>
            </div>
            <div class="menu-text">
                <h3>Kelola Produk</h3>
                <p>Atur data barang, stok, dan harga</p>
            </div>
        </a>

        <!-- ADMIN DAN KASIR BISA MELAKUKAN TRANSAKSI -->
        <a href="transaksi.php" class="menu-card transaksi">
            <div class="menu-icon-wrapper">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>
            <div class="menu-text">
                <h3>Transaksi Baru</h3>
                <p>Mulai proses penjualan kasir</p>
            </div>
        </a>

        <!-- HANYA ADMIN YANG BISA LIHAT LAPORAN PENJUALAN -->
        <?php
        if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') { ?>
        <a href="laporan.php" class="menu-card laporan">
            <div class="menu-icon-wrapper">
                <i class="fa-solid fa-chart-line"></i>
            </div>
            <div class="menu-text">
                <h3>Laporan Penjualan</h3>
                <p>Pantau omzet & cetak ulang nota</p>
            </div>
        </a>
        <?php } ?>
    </div>

    <!-- 4. Area Visualisasi Grafik -->
    <div class="chart-card">
        <div class="chart-header">
            <h3><i class="fa-solid fa-chart-area"></i> Tren Penjualan Mingguan</h3>
        </div>
        <canvas id="myChart" style="max-height: 350px;"></canvas>
    </div>

</div>

<!-- Inisialisasi Chart JS dengan Palet Warna Menarik -->
<script>
    const labelsData = <?php echo $labels_json; ?>;
    const omzetData = <?php echo $data_json; ?>;

    const ctx = document.getElementById('myChart').getContext('2d');
    
    // Memberikan gradien halus di bawah garis grafik
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(79, 70, 229, 0.3)');
    gradient.addColorStop(1, 'rgba(79, 70, 229, 0.0)');

    const myChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labelsData,
            datasets: [{
                label: 'Omzet Penjualan (Rp)',
                data: omzetData,
                backgroundColor: gradient,
                borderColor: '#4f46e5',
                borderWidth: 3,
                tension: 0.35,
                fill: true,
                pointBackgroundColor: '#4f46e5',
                pointHoverRadius: 7,
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#f1f5f9'
                    },
                    ticks: {
                        color: '#94a3b8',
                        font: { family: 'Inter', size: 11 },
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#94a3b8',
                        font: { family: 'Inter', size: 11 }
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#1e293b',
                    titleFont: { family: 'Inter', size: 12 },
                    bodyFont: { family: 'Inter', size: 12 },
                    padding: 12,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            let val = context.parsed.y;
                            return ' Pendapatan: Rp ' + val.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
</script>

</body>
</html>
<?php
/**
 * DASHBOARD TEST - SIMULASI LOGIN
 * File ini untuk testing dashboard tanpa perlu login
 * Akses: http://localhost/berita/admin_test.php
 */

session_start();
$_SESSION['username'] = 'admin_test';

// Include yang sama dengan dashboard
require_once 'config/config.php';
require_once 'config/koneksi_masjid.php';

// GET STATISTIK (persis sama dengan dashboard)
$sql_waktu = "SELECT COUNT(*) as total FROM waktu_sholat";
$sql_pengurus = "SELECT COUNT(*) as total FROM struktur_pengurus WHERE status_aktif = 1";
$sql_denah = "SELECT COUNT(*) as total FROM denah_masjid";
$sql_jadwal = "SELECT COUNT(*) as total FROM jadwal_imam WHERE tanggal >= CURDATE()";
$sql_keuangan_masuk = "SELECT SUM(jumlah) as total FROM keuangan_masjid WHERE jenis = 'pemasukan' AND MONTH(tanggal) = MONTH(NOW())";
$sql_keuangan_keluar = "SELECT SUM(jumlah) as total FROM keuangan_masjid WHERE jenis = 'pengeluaran' AND MONTH(tanggal) = MONTH(NOW())";
$sql_kegiatan = "SELECT COUNT(*) as total FROM family_corner WHERE tanggal_acara >= CURDATE()";
$sql_donasi = "SELECT COUNT(*) as total FROM open_donasi WHERE status = 'aktif'";
$sql_donasi_terkumpul = "SELECT SUM(jumlah_donasi) as total FROM donatur WHERE status_terima = 'terverifikasi'";

$stat_waktu = $mysqli->query($sql_waktu)->fetch_assoc();
$stat_pengurus = $mysqli->query($sql_pengurus)->fetch_assoc();
$stat_denah = $mysqli->query($sql_denah)->fetch_assoc();
$stat_jadwal = $mysqli->query($sql_jadwal)->fetch_assoc();
$stat_masuk = $mysqli->query($sql_keuangan_masuk)->fetch_assoc();
$stat_keluar = $mysqli->query($sql_keuangan_keluar)->fetch_assoc();
$stat_kegiatan = $mysqli->query($sql_kegiatan)->fetch_assoc();
$stat_donasi = $mysqli->query($sql_donasi)->fetch_assoc();
$stat_donasi_terkumpul = $mysqli->query($sql_donasi_terkumpul)->fetch_assoc();

$total_masuk = $stat_masuk['total'] ? $stat_masuk['total'] : 0;
$total_keluar = $stat_keluar['total'] ? $stat_keluar['total'] : 0;
$saldo = $total_masuk - $total_keluar;
$total_donasi = $stat_donasi_terkumpul['total'] ? $stat_donasi_terkumpul['total'] : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Fitur Masjid - TEST</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <style>
        :root {
            --hijau: #008000;
            --hijau-gelap: #004d00;
            --hijau-medium: #006600;
            --hijau-muda: #90EE90;
        }
        
        body {
            background-color: #f5f5f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background-color: var(--hijau) !important;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: bold;
            font-size: 18px;
        }
        
        .stat-card {
            background: white;
            border-left: 4px solid var(--hijau);
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.08);
            transition: transform 0.2s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: var(--hijau);
            margin: 10px 0;
        }
        
        .stat-label {
            color: #666;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .stat-icon {
            font-size: 28px;
            color: var(--hijau-muda);
            margin-bottom: 10px;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 30px;
        }
        
        .menu-btn {
            background: white;
            border: 2px solid var(--hijau);
            color: var(--hijau);
            padding: 15px;
            border-radius: 5px;
            text-align: center;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }
        
        .menu-btn:hover {
            background: var(--hijau);
            color: white;
            text-decoration: none;
            transform: scale(1.05);
        }
        
        .menu-icon {
            font-size: 24px;
        }
        
        .test-badge {
            display: inline-block;
            background-color: #ff6b6b;
            color: white;
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: bold;
            margin-left: 10px;
        }
        
        h1 {
            color: var(--hijau);
            margin-bottom: 30px;
            font-weight: bold;
        }
        
        .container {
            background: white;
            padding: 30px;
            border-radius: 5px;
            margin-top: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.08);
        }
    </style>
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-inverse">
        <div class="container-fluid">
            <div class="navbar-header">
                <span class="navbar-brand">🟢 Dashboard Masjid Narasi Dian</span>
            </div>
            <div class="navbar-text navbar-right">
                <span class="test-badge">⚠️ TEST MODE</span>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="container">
        <h1>Dashboard Admin - Fitur Masjid <span class="test-badge">TEST</span></h1>
        
        <div class="row">
            <!-- Waktu Sholat -->
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">⏰</div>
                    <div class="stat-label">Jadwal Sholat</div>
                    <div class="stat-number"><?php echo $stat_waktu['total']; ?></div>
                    <small>Hari dalam seminggu</small>
                </div>
            </div>

            <!-- Pengurus -->
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-label">Pengurus Aktif</div>
                    <div class="stat-number"><?php echo $stat_pengurus['total']; ?></div>
                    <small>Orang dalam organisasi</small>
                </div>
            </div>

            <!-- Denah -->
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">🏢</div>
                    <div class="stat-label">Ruangan</div>
                    <div class="stat-number"><?php echo $stat_denah['total']; ?></div>
                    <small>Ruang di masjid</small>
                </div>
            </div>

            <!-- Jadwal Imam -->
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">📅</div>
                    <div class="stat-label">Jadwal Imam</div>
                    <div class="stat-number"><?php echo $stat_jadwal['total']; ?></div>
                    <small>Jadwal akan datang</small>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Keuangan Masuk -->
            <div class="col-md-3">
                <div class="stat-card" style="border-left-color: #27ae60;">
                    <div class="stat-icon">📈</div>
                    <div class="stat-label">Pemasukan</div>
                    <div class="stat-number" style="color: #27ae60;">
                        Rp <?php echo number_format($total_masuk, 0, ',', '.'); ?>
                    </div>
                    <small>Bulan ini</small>
                </div>
            </div>

            <!-- Keuangan Keluar -->
            <div class="col-md-3">
                <div class="stat-card" style="border-left-color: #e74c3c;">
                    <div class="stat-icon">📉</div>
                    <div class="stat-label">Pengeluaran</div>
                    <div class="stat-number" style="color: #e74c3c;">
                        Rp <?php echo number_format($total_keluar, 0, ',', '.'); ?>
                    </div>
                    <small>Bulan ini</small>
                </div>
            </div>

            <!-- Saldo -->
            <div class="col-md-3">
                <div class="stat-card" style="border-left-color: #3498db;">
                    <div class="stat-icon">💰</div>
                    <div class="stat-label">Saldo</div>
                    <div class="stat-number" style="color: #3498db;">
                        Rp <?php echo number_format($saldo, 0, ',', '.'); ?>
                    </div>
                    <small>Saldo bersih</small>
                </div>
            </div>

            <!-- Family Corner -->
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">🎯</div>
                    <div class="stat-label">Kegiatan</div>
                    <div class="stat-number"><?php echo $stat_kegiatan['total']; ?></div>
                    <small>Kegiatan keluarga</small>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Donasi -->
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon">🎁</div>
                    <div class="stat-label">Campaign Aktif</div>
                    <div class="stat-number"><?php echo $stat_donasi['total']; ?></div>
                    <small>Kampanye donasi</small>
                </div>
            </div>

            <!-- Donasi Terkumpul -->
            <div class="col-md-4">
                <div class="stat-card" style="border-left-color: #9b59b6;">
                    <div class="stat-icon">💎</div>
                    <div class="stat-label">Donasi Terkumpul</div>
                    <div class="stat-number" style="color: #9b59b6;">
                        Rp <?php echo number_format($total_donasi, 0, ',', '.'); ?>
                    </div>
                    <small>Donasi terverifikasi</small>
                </div>
            </div>

            <!-- Status -->
            <div class="col-md-4">
                <div class="stat-card" style="border-left-color: #1abc9c;">
                    <div class="stat-icon">✅</div>
                    <div class="stat-label">Status</div>
                    <div class="stat-number" style="color: #1abc9c; font-size: 18px;">Aktif</div>
                    <small>Database terhubung</small>
                </div>
            </div>
        </div>

        <hr style="margin: 40px 0;">

        <!-- MENU ADMIN -->
        <h3 style="color: var(--hijau); margin-bottom: 20px;">Menu Manajemen Fitur</h3>
        <div class="menu-grid">
            <a href="admin/waktu-sholat-admin.php" class="menu-btn">
                <span class="menu-icon">⏰</span>
                Waktu Sholat
            </a>
            <a href="admin/pengurus-admin.php" class="menu-btn">
                <span class="menu-icon">👥</span>
                Pengurus
            </a>
            <a href="admin/denah-admin.php" class="menu-btn">
                <span class="menu-icon">🏢</span>
                Denah Masjid
            </a>
            <a href="admin/jadwal-imam-admin.php" class="menu-btn">
                <span class="menu-icon">📅</span>
                Jadwal Imam
            </a>
            <a href="admin/keuangan-admin.php" class="menu-btn">
                <span class="menu-icon">💰</span>
                Keuangan
            </a>
            <a href="admin/progres-admin.php" class="menu-btn">
                <span class="menu-icon">🏗️</span>
                Progres
            </a>
            <a href="admin/family-admin.php" class="menu-btn">
                <span class="menu-icon">👨‍👩‍👧</span>
                Family Corner
            </a>
            <a href="admin/donasi-admin.php" class="menu-btn">
                <span class="menu-icon">🎁</span>
                Donasi
            </a>
        </div>

        <hr style="margin: 40px 0;">

        <!-- INFO -->
        <div style="background-color: #e8f5e9; border-left: 4px solid var(--hijau); padding: 15px; border-radius: 3px;">
            <h4 style="color: var(--hijau);">✅ Dashboard Berhasil!</h4>
            <p>
                Database sudah terkoneksi dan data muncul dengan normal! 
            </p>
            <p style="font-size: 12px; color: #666;">
                <strong>Catatan:</strong> Ini adalah halaman test. Untuk mengakses dashboard asli, 
                silakan <a href="admin/index.php">login terlebih dahulu</a> atau akses 
                <code>admin/masjid-dashboard.php</code> setelah login.
            </p>
        </div>
    </div>

    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>

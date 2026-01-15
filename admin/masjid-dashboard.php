<?php
/**
 * DASHBOARD ADMIN - FITUR MASJID
 * File: admin/masjid-dashboard.php
 */

require_once '../config/config.php';
require_once '../config/koneksi.php';

// CEK LOGIN
if(!isset($_SESSION['admin']) || $_SESSION['admin'] !== 1){
    header('Location: index.php');
    exit;
}

// GET STATISTIK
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
    <title>Dashboard Fitur Masjid</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../dist/css/style.css">
    <link rel="stylesheet" href="../dist/css/admin.css">
    <style>
        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            border-top: 4px solid #008000;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            box-shadow: 0 5px 15px rgba(0,128,0,0.2);
            transform: translateY(-5px);
        }
        .stat-icon {
            font-size: 40px;
            margin-bottom: 10px;
        }
        .stat-label {
            color: #666;
            font-size: 13px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        .stat-value {
            color: #008000;
            font-size: 28px;
            font-weight: bold;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .menu-card {
            background: white;
            border-radius: 8px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            border: 2px solid #f0f0f0;
        }
        .menu-card:hover {
            border-color: #008000;
            box-shadow: 0 5px 15px rgba(0,128,0,0.2);
            transform: translateY(-5px);
        }
        .menu-icon {
            font-size: 50px;
            margin-bottom: 15px;
        }
        .menu-title {
            color: #008000;
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 10px;
        }
        .menu-link {
            display: inline-block;
            background: #008000;
            color: white;
            padding: 8px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .menu-link:hover {
            background: #004d00;
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container-fluid" style="padding: 20px;">
    <h2 style="color: #008000; margin-bottom: 30px;">📊 DASHBOARD ADMIN - FITUR MASJID</h2>

    <!-- STATISTIK -->
    <div class="row">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon">🕌</div>
                <div class="stat-label">Waktu Sholat</div>
                <div class="stat-value"><?php echo $stat_waktu['total']; ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-label">Pengurus Aktif</div>
                <div class="stat-value"><?php echo $stat_pengurus['total']; ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon">🏛️</div>
                <div class="stat-label">Ruangan</div>
                <div class="stat-value"><?php echo $stat_denah['total']; ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon">📅</div>
                <div class="stat-label">Jadwal Mendatang</div>
                <div class="stat-value"><?php echo $stat_jadwal['total']; ?></div>
            </div>
        </div>
    </div>

    <div class="row" style="margin-top: 20px;">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon">💚</div>
                <div class="stat-label">Pemasukan Bulan Ini</div>
                <div class="stat-value" style="color: #27ae60;">Rp. <?php echo number_format($total_masuk, 0, ',', '.'); ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon">💔</div>
                <div class="stat-label">Pengeluaran Bulan Ini</div>
                <div class="stat-value" style="color: #e74c3c;">Rp. <?php echo number_format($total_keluar, 0, ',', '.'); ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon">👨‍👩‍👧‍👦</div>
                <div class="stat-label">Kegiatan Keluarga</div>
                <div class="stat-value"><?php echo $stat_kegiatan['total']; ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon">💰</div>
                <div class="stat-label">Donasi Terkumpul</div>
                <div class="stat-value" style="color: #27ae60;">Rp. <?php echo number_format($total_donasi, 0, ',', '.'); ?></div>
            </div>
        </div>
    </div>

    <!-- MENU FITUR -->
    <h3 style="color: #008000; margin-top: 40px; margin-bottom: 20px;">⚙️ KELOLA FITUR MASJID</h3>
    
    <div class="menu-grid">
        <!-- WAKTU SHOLAT -->
        <div class="menu-card">
            <div class="menu-icon">🕐</div>
            <div class="menu-title">Waktu Sholat</div>
            <p style="color: #666; font-size: 12px; margin-bottom: 15px;">Kelola jadwal waktu sholat harian</p>
            <a href="waktu-sholat-admin.php" class="menu-link">Kelola →</a>
        </div>

        <!-- STRUKTUR PENGURUS -->
        <div class="menu-card">
            <div class="menu-icon">👤</div>
            <div class="menu-title">Struktur Pengurus</div>
            <p style="color: #666; font-size: 12px; margin-bottom: 15px;">Kelola daftar pengurus masjid</p>
            <a href="pengurus-admin.php" class="menu-link">Kelola →</a>
        </div>

        <!-- DENAH MASJID -->
        <div class="menu-card">
            <div class="menu-icon">🏢</div>
            <div class="menu-title">Denah Masjid</div>
            <p style="color: #666; font-size: 12px; margin-bottom: 15px;">Kelola layout ruangan & kapasitas</p>
            <a href="denah-admin.php" class="menu-link">Kelola →</a>
        </div>

        <!-- JADWAL IMAM -->
        <div class="menu-card">
            <div class="menu-icon">📅</div>
            <div class="menu-title">Jadwal Imam</div>
            <p style="color: #666; font-size: 12px; margin-bottom: 15px;">Kelola jadwal imam & khutbah</p>
            <a href="jadwal-imam-admin.php" class="menu-link">Kelola →</a>
        </div>

        <!-- KEUANGAN -->
        <div class="menu-card">
            <div class="menu-icon">💰</div>
            <div class="menu-title">Keuangan Masjid</div>
            <p style="color: #666; font-size: 12px; margin-bottom: 15px;">Kelola pemasukan & pengeluaran</p>
            <a href="keuangan-admin.php" class="menu-link">Kelola →</a>
        </div>

        <!-- PROGRES PEMBANGUNAN -->
        <div class="menu-card">
            <div class="menu-icon">🏗️</div>
            <div class="menu-title">Progres Pembangunan</div>
            <p style="color: #666; font-size: 12px; margin-bottom: 15px;">Kelola proyek & renovasi</p>
            <a href="progres-admin.php" class="menu-link">Kelola →</a>
        </div>

        <!-- FAMILY CORNER -->
        <div class="menu-card">
            <div class="menu-icon">👨‍👩‍👧‍👦</div>
            <div class="menu-title">Family Corner</div>
            <p style="color: #666; font-size: 12px; margin-bottom: 15px;">Kelola kegiatan keluarga</p>
            <a href="family-admin.php" class="menu-link">Kelola →</a>
        </div>

        <!-- OPEN DONASI -->
        <div class="menu-card">
            <div class="menu-icon">💚</div>
            <div class="menu-title">Open Donasi</div>
            <p style="color: #666; font-size: 12px; margin-bottom: 15px;">Kelola campaign donasi & donatur</p>
            <a href="donasi-admin.php" class="menu-link">Kelola →</a>
        </div>
    </div>
</div>

<script src="../assets/jquery/jquery-2.1.4.min.js"></script>
<script src="../assets/bootstrap/js/bootstrap.min.js"></script>
<?php include '../footer.php'; ?>
</body>
</html>

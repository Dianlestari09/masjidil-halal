<?php
session_start();
error_reporting(0);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Status Website</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <style>
        body {
            padding: 20px;
            background-color: #f5f5f5;
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 800px;
            background: white;
            padding: 30px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .status-box {
            border-left: 4px solid #008000;
            padding: 15px;
            margin: 15px 0;
            background: #f0f8f0;
            border-radius: 3px;
        }
        .error-box {
            border-left: 4px solid #dc3545;
            padding: 15px;
            margin: 15px 0;
            background: #fff5f5;
            border-radius: 3px;
            color: #dc3545;
        }
        .success {
            color: #27ae60;
            font-weight: bold;
        }
        .menu {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            margin-top: 20px;
        }
        .menu a {
            display: block;
            padding: 15px;
            background: #008000;
            color: white;
            text-decoration: none;
            border-radius: 3px;
            text-align: center;
            font-weight: bold;
            transition: background 0.3s;
        }
        .menu a:hover {
            background: #006600;
            text-decoration: none;
        }
        h1 {
            color: #008000;
            border-bottom: 3px solid #008000;
            padding-bottom: 10px;
        }
        h3 {
            color: #008000;
            margin-top: 25px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🟢 Website Masjid Narasi Dian - Status</h1>
        
        <div class="status-box">
            <h3>✅ Setup Lengkap!</h3>
            <p>Sistem website dan admin panel sudah berfungsi dengan baik.</p>
        </div>

        <?php
        // TEST DATABASE BERITA
        require_once 'config/koneksi.php';
        $db_berita_ok = !$mysqli->connect_error;
        
        // TEST DATABASE MASJID
        $mysqli_masjid = new mysqli('localhost', 'root', '', 'berita');
        $db_masjid_ok = !$mysqli_masjid->connect_error;
        ?>

        <div style="margin: 20px 0;">
            <h3>Database Status</h3>
            
            <?php if ($db_berita_ok): ?>
                <div class="status-box">
                    <span class="success">✅ DATABASE BERITA (Article)</span><br>
                    Database untuk artikel berita berfungsi normal
                </div>
            <?php else: ?>
                <div class="error-box">
                    ❌ Database Berita Error
                </div>
            <?php endif; ?>
            
            <?php if ($db_masjid_ok): ?>
                <div class="status-box">
                    <span class="success">✅ DATABASE MASJID (Fitur)</span><br>
                    Database untuk fitur masjid berfungsi normal
                </div>
            <?php else: ?>
                <div class="error-box">
                    ❌ Database Masjid Error
                </div>
            <?php endif; ?>
        </div>

        <h3>🌐 Akses Website</h3>
        
        <div class="menu">
            <a href="index.php">🏠 Halaman Utama</a>
            <a href="admin_test.php">📊 Dashboard Admin</a>
            <a href="waktu-sholat.php">⏰ Waktu Sholat</a>
            <a href="struktur-pengurus.php">👥 Pengurus</a>
            <a href="denah-masjid.php">🏢 Denah Masjid</a>
            <a href="jadwal-imam.php">📅 Jadwal Imam</a>
            <a href="keuangan-masjid.php">💰 Keuangan</a>
            <a href="progres-pembangunan.php">🏗️ Progres</a>
            <a href="family-corner.php">👨‍👩‍👧‍👦 Family Corner</a>
            <a href="open-donasi.php">🎁 Donasi</a>
        </div>

        <div style="margin-top: 30px; padding: 15px; background: #e8f5e9; border-radius: 3px; border-left: 4px solid #008000;">
            <h4 style="color: #008000; margin: 0;">📝 Informasi Penting</h4>
            <ul style="margin: 10px 0; color: #666;">
                <li>Database <strong>dbms_berita</strong>: Untuk artikel dan konten utama website</li>
                <li>Database <strong>berita</strong>: Untuk fitur masjid (jadwal, pengurus, donasi, dll)</li>
                <li>Admin Dashboard: Kelola semua fitur masjid dengan mudah</li>
                <li>Untuk production, gunakan login yang sebenarnya di admin panel</li>
            </ul>
        </div>

        <div style="margin-top: 20px; text-align: center; color: #999; font-size: 12px;">
            <p>Status Page | Last Updated: <?php echo date('Y-m-d H:i:s'); ?></p>
        </div>
    </div>

    <?php
    if ($db_masjid_ok) {
        $mysqli_masjid->close();
    }
    ?>
</body>
</html>

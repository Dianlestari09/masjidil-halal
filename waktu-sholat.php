<?php
/**
 * WAKTU SHOLAT
 * File: waktu-sholat.php
 * Gunakan query di bawah ini
 */

require_once 'config/config.php';
require_once 'config/koneksi.php';

// QUERY UNTUK AMBIL JADWAL SHOLAT HARI INI
$hari_ini = date('l');
$hari_indo = [
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu',
    'Sunday' => 'Minggu'
];

$hari_nama = $hari_indo[$hari_ini];

$sql_sholat = "SELECT * FROM waktu_sholat WHERE hari = '$hari_nama'";
$result_sholat = $mysqli->query($sql_sholat) or die($mysqli->error);
$waktu = $result_sholat->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Jadwal Waktu Sholat</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="dist/css/style.css">
</head>
<body>
<?php include 'header.php'; ?>

<div class="container" style="margin-top: 20px;">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <h2 style="color: #008000;">📅 Jadwal Waktu Sholat</h2>
                    <p>Hari: <strong><?php echo $hari_nama; ?></strong> | Tanggal: <strong><?php echo date('d-m-Y'); ?></strong></p>
                    
                    <div class="row">
                        <div class="col-md-4" style="margin-bottom: 20px;">
                            <div style="background: #008000; color: white; padding: 20px; border-radius: 8px; text-align: center;">
                                <h4>🌅 SUBUH</h4>
                                <p style="font-size: 32px; font-weight: bold;"><?php echo $waktu['subuh']; ?></p>
                            </div>
                        </div>
                        <div class="col-md-4" style="margin-bottom: 20px;">
                            <div style="background: #004d00; color: white; padding: 20px; border-radius: 8px; text-align: center;">
                                <h4>☀️ DZUHUR</h4>
                                <p style="font-size: 32px; font-weight: bold;"><?php echo $waktu['dzuhur']; ?></p>
                            </div>
                        </div>
                        <div class="col-md-4" style="margin-bottom: 20px;">
                            <div style="background: #006600; color: white; padding: 20px; border-radius: 8px; text-align: center;">
                                <h4>🌤️ ASHAR</h4>
                                <p style="font-size: 32px; font-weight: bold;"><?php echo $waktu['ashar']; ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6" style="margin-bottom: 20px;">
                            <div style="background: #ff6600; color: white; padding: 20px; border-radius: 8px; text-align: center;">
                                <h4>🌅 MAGRIB</h4>
                                <p style="font-size: 32px; font-weight: bold;"><?php echo $waktu['magrib']; ?></p>
                            </div>
                        </div>
                        <div class="col-md-6" style="margin-bottom: 20px;">
                            <div style="background: #1a1a1a; color: white; padding: 20px; border-radius: 8px; text-align: center;">
                                <h4>🌙 ISYA</h4>
                                <p style="font-size: 32px; font-weight: bold;"><?php echo $waktu['isya']; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>

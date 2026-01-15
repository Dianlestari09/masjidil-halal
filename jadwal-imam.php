<?php
/**
 * JADWAL IMAM
 * File: jadwal-imam.php
 */

require_once 'config/config.php';
require_once 'config/koneksi.php';

// QUERY AMBIL DATA JADWAL
$sql_jadwal = "SELECT * FROM jadwal_imam WHERE tanggal >= CURDATE() ORDER BY tanggal ASC, waktu ASC LIMIT 30";
$result_jadwal = $mysqli->query($sql_jadwal) or die($mysqli->error);

// QUERY AMBIL DATA IMAM AKTUAL (YANG SUDAH SELESAI)
$sql_histori = "SELECT * FROM jadwal_imam WHERE tanggal < CURDATE() ORDER BY tanggal DESC, waktu DESC LIMIT 10";
$result_histori = $mysqli->query($sql_histori) or die($mysqli->error);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Jadwal Imam & Khutbah</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="dist/css/style.css">
    <style>
        .jadwal-card {
            background: white;
            border-left: 5px solid #008000;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 3px;
            box-shadow: 0 1px 3px rgba(0,128,0,0.1);
            transition: all 0.3s ease;
        }
        .jadwal-card:hover {
            box-shadow: 0 3px 8px rgba(0,128,0,0.2);
        }
        .jadwal-tanggal {
            background: #008000;
            color: white;
            padding: 10px;
            border-radius: 5px;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 10px;
        }
        .jadwal-waktu {
            color: #008000;
            font-size: 16px;
            font-weight: bold;
        }
        .jadwal-info {
            margin-top: 10px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .jadwal-row {
            display: flex;
            align-items: center;
            padding: 5px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .jadwal-row:last-child {
            border-bottom: none;
        }
        .jadwal-label {
            color: #008000;
            font-weight: bold;
            width: 100px;
            font-size: 12px;
        }
        .jadwal-value {
            color: #333;
            flex: 1;
        }
        .tab-content {
            margin-top: 20px;
        }
        .nav-tabs > li.active > a {
            color: #008000;
            border-bottom: 3px solid #008000;
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container" style="margin-top: 30px; margin-bottom: 30px;">
    <h2 style="color: #008000; text-align: center; margin-bottom: 30px;">
        🕌 JADWAL IMAM & KHUTBAH MASJID
    </h2>

    <!-- TAB JADWAL MENDATANG & RIWAYAT -->
    <ul class="nav nav-tabs" role="tablist" style="border-bottom: 2px solid #008000;">
        <li role="presentation" class="active">
            <a href="#jadwal-mendatang" aria-controls="jadwal-mendatang" role="tab" data-toggle="tab" style="color: #008000; font-weight: bold;">
                📅 Jadwal Mendatang
            </a>
        </li>
        <li role="presentation">
            <a href="#jadwal-riwayat" aria-controls="jadwal-riwayat" role="tab" data-toggle="tab" style="color: #666; font-weight: bold;">
                📜 Riwayat
            </a>
        </li>
    </ul>

    <!-- CONTENT JADWAL MENDATANG -->
    <div class="tab-content">
        <div role="tabpanel" class="tab-pane fade in active" id="jadwal-mendatang">
            <?php 
            if($result_jadwal->num_rows > 0):
                $tanggal_sebelumnya = '';
                while($jadwal = $result_jadwal->fetch_assoc()):
                    $tanggal_format = strtotime($jadwal['tanggal']);
                    $hari = array('Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu');
                    $hari_nama = $hari[date('w', $tanggal_format)];
                    $tanggal_show = $hari_nama . ', ' . date('d M Y', $tanggal_format);
                    
                    // Tampilkan separator tanggal
                    if($tanggal_show !== $tanggal_sebelumnya): 
            ?>
                        <h4 style="color: #008000; margin-top: 20px; margin-bottom: 15px; font-weight: bold;">
                            📆 <?php echo $tanggal_show; ?>
                        </h4>
            <?php
                        $tanggal_sebelumnya = $tanggal_show;
                    endif;
            ?>
                    <!-- CARD JADWAL -->
                    <div class="jadwal-card">
                        <div class="jadwal-waktu">🕐 <?php echo date('H:i', strtotime($jadwal['waktu'])); ?> WIB</div>
                        
                        <div class="jadwal-info">
                            <?php if($jadwal['nama_imam']): ?>
                                <div class="jadwal-row">
                                    <span class="jadwal-label">👤 Imam</span>
                                    <span class="jadwal-value"><?php echo $jadwal['nama_imam']; ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if($jadwal['nama_khutbah']): ?>
                                <div class="jadwal-row">
                                    <span class="jadwal-label">🎤 Khutbah</span>
                                    <span class="jadwal-value"><?php echo $jadwal['nama_khutbah']; ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if($jadwal['nama_bilal']): ?>
                                <div class="jadwal-row">
                                    <span class="jadwal-label">🔊 Bilal</span>
                                    <span class="jadwal-value"><?php echo $jadwal['nama_bilal']; ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if($jadwal['nama_pengganti']): ?>
                                <div class="jadwal-row">
                                    <span class="jadwal-label">🔄 Pengganti</span>
                                    <span class="jadwal-value"><?php echo $jadwal['nama_pengganti']; ?></span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if($jadwal['catatan']): ?>
                            <p style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #f0f0f0; color: #666; font-size: 12px;">
                                📝 <strong>Catatan:</strong> <?php echo $jadwal['catatan']; ?>
                            </p>
                        <?php endif; ?>
                    </div>
            <?php
                endwhile;
            else:
            ?>
                <div style="background: #fff0f0; border-left: 4px solid #ff6b6b; padding: 20px; margin-top: 20px;">
                    <p style="color: #666; margin: 0;">Belum ada jadwal imam untuk periode berikutnya.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- CONTENT JADWAL RIWAYAT -->
        <div role="tabpanel" class="tab-pane fade" id="jadwal-riwayat">
            <?php 
            if($result_histori->num_rows > 0):
                while($riwayat = $result_histori->fetch_assoc()):
                    $tanggal_format = strtotime($riwayat['tanggal']);
                    $hari = array('Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu');
                    $hari_nama = $hari[date('w', $tanggal_format)];
            ?>
                    <div class="jadwal-card" style="opacity: 0.85; border-left-color: #999;">
                        <div style="color: #999; font-size: 12px; margin-bottom: 8px;">
                            <?php echo $hari_nama . ', ' . date('d M Y', $tanggal_format); ?> 
                            - <?php echo date('H:i', strtotime($riwayat['waktu'])); ?> WIB
                        </div>
                        
                        <div class="jadwal-info" style="font-size: 13px;">
                            <?php if($riwayat['nama_imam']): ?>
                                <div class="jadwal-row">
                                    <span class="jadwal-label">👤 Imam</span>
                                    <span class="jadwal-value"><?php echo $riwayat['nama_imam']; ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if($riwayat['nama_khutbah']): ?>
                                <div class="jadwal-row">
                                    <span class="jadwal-label">🎤 Khutbah</span>
                                    <span class="jadwal-value"><?php echo $riwayat['nama_khutbah']; ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
            <?php
                endwhile;
            else:
            ?>
                <div style="background: #f0f8f0; border-left: 4px solid #008000; padding: 20px; margin-top: 20px;">
                    <p style="color: #666; margin: 0;">Belum ada riwayat jadwal imam.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Info tambahan -->
    <div style="background: #f0f8f0; border-left: 4px solid #008000; padding: 20px; margin-top: 30px;">
        <h4 style="color: #008000; margin-bottom: 10px;">ℹ️ Informasi</h4>
        <p>Jadwal imam dan khutbah dapat berubah sewaktu-waktu sesuai dengan kebutuhan masjid. 
        Pastikan Anda mengecek jadwal terbaru sebelum acara dimulai. Terima kasih.</p>
    </div>
</div>

<script src="assets/jquery/jquery-2.1.4.min.js"></script>
<script src="assets/bootstrap/js/bootstrap.min.js"></script>
<?php include 'footer.php'; ?>
</body>
</html>

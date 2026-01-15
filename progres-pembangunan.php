<?php
/**
 * PROGRES PEMBANGUNAN MASJID
 * File: progres-pembangunan.php
 */

require_once 'config/config.php';
require_once 'config/koneksi.php';

// QUERY AMBIL DATA PROGRES
$sql_progres = "SELECT * FROM progres_pembangunan WHERE status != 'selesai' ORDER BY created_at DESC";
$result_progres = $mysqli->query($sql_progres) or die($mysqli->error);

// QUERY AMBIL DATA YANG SUDAH SELESAI
$sql_selesai = "SELECT * FROM progres_pembangunan WHERE status = 'selesai' ORDER BY tgl_selesai DESC LIMIT 10";
$result_selesai = $mysqli->query($sql_selesai) or die($mysqli->error);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Progres Pembangunan</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="dist/css/style.css">
    <style>
        .progres-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,128,0,0.1);
            margin-bottom: 20px;
        }
        .progres-header {
            background: linear-gradient(135deg, #008000, #004d00);
            color: white;
            padding: 15px;
        }
        .progres-header h4 {
            margin: 0 0 5px 0;
            font-weight: bold;
        }
        .progres-status {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-dalam-proses {
            background: rgba(255,255,255,0.3);
            color: white;
        }
        .status-direncanakan {
            background: rgba(255,255,255,0.2);
            color: white;
        }
        .status-selesai {
            background: #27ae60;
            color: white;
        }
        .progres-body {
            padding: 20px;
        }
        .progres-bar-container {
            background: #f0f0f0;
            border-radius: 10px;
            height: 25px;
            overflow: hidden;
            margin: 15px 0;
            border: 1px solid #ddd;
        }
        .progres-bar {
            background: linear-gradient(90deg, #008000, #006600);
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 12px;
            font-weight: bold;
            transition: width 0.5s ease;
        }
        .detail-progres {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin: 15px 0;
        }
        .detail-item {
            padding: 10px;
            background: #f9f9f9;
            border-left: 3px solid #008000;
            border-radius: 3px;
        }
        .detail-label {
            color: #008000;
            font-weight: bold;
            font-size: 12px;
            display: block;
            text-transform: uppercase;
        }
        .detail-value {
            color: #333;
            font-size: 14px;
            margin-top: 3px;
        }
        .progres-footer {
            padding: 15px 20px;
            background: #f9f9f9;
            border-top: 1px solid #eee;
            font-size: 12px;
            color: #666;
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
        🏗️ PROGRES PEMBANGUNAN MASJID
    </h2>

    <!-- TAB -->
    <ul class="nav nav-tabs" role="tablist" style="border-bottom: 2px solid #008000;">
        <li role="presentation" class="active">
            <a href="#progres-aktif" aria-controls="progres-aktif" role="tab" data-toggle="tab" style="color: #008000; font-weight: bold;">
                🔨 Proyek Aktif
            </a>
        </li>
        <li role="presentation">
            <a href="#progres-selesai" aria-controls="progres-selesai" role="tab" data-toggle="tab" style="color: #666; font-weight: bold;">
                ✅ Proyek Selesai
            </a>
        </li>
    </ul>

    <!-- PROGRES AKTIF -->
    <div class="tab-content">
        <div role="tabpanel" class="tab-pane fade in active" id="progres-aktif">
            <?php 
            if($result_progres->num_rows > 0):
                while($progres = $result_progres->fetch_assoc()):
                    $persentase = isset($progres['persentase']) ? $progres['persentase'] : 0;
                    $status_class = 'status-' . strtolower(str_replace(' ', '_', $progres['status']));
            ?>
                    <div class="progres-card">
                        <!-- HEADER -->
                        <div class="progres-header">
                            <h4><?php echo $progres['nama_proyek']; ?></h4>
                            <span class="progres-status <?php echo $status_class; ?>">
                                <?php echo ucfirst($progres['status']); ?>
                            </span>
                        </div>

                        <!-- BODY -->
                        <div class="progres-body">
                            <!-- FOTO PROYEK -->
                            <?php if($progres['foto']): ?>
                                <div style="margin-bottom: 20px; text-align: center;">
                                    <img src="<?php echo $progres['foto']; ?>" alt="<?php echo $progres['nama_proyek']; ?>" style="max-width: 100%; height: auto; max-height: 400px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,128,0,0.15);">
                                </div>
                            <?php endif; ?>
                            
                            <!-- PROGRES BAR -->
                            <div>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                                    <span style="font-weight: bold; color: #008000;">Progres Pembangunan</span>
                                    <span style="font-weight: bold; color: #008000;"><?php echo $persentase; ?>%</span>
                                </div>
                                <div class="progres-bar-container">
                                    <div class="progres-bar" style="width: <?php echo $persentase; ?>%;"></div>
                                </div>
                            </div>

                            <!-- DETAIL -->
                            <div class="detail-progres">
                                <div class="detail-item">
                                    <span class="detail-label">📅 Tanggal Mulai</span>
                                    <span class="detail-value"><?php echo date('d M Y', strtotime($progres['tgl_mulai'])); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">🎯 Target Selesai</span>
                                    <span class="detail-value"><?php echo date('d M Y', strtotime($progres['tgl_target_selesai'])); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">💵 Anggaran</span>
                                    <span class="detail-value">Rp. <?php echo number_format($progres['total_anggaran'], 0, ',', '.'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">💸 Realisasi</span>
                                    <span class="detail-value">Rp. <?php echo number_format($progres['realisasi_anggaran'], 0, ',', '.'); ?></span>
                                </div>
                            </div>

                            <!-- DESKRIPSI -->
                            <?php if($progres['deskripsi']): ?>
                                <div style="margin-top: 15px; padding: 15px; background: #f9f9f9; border-radius: 5px;">
                                    <p style="margin: 0; color: #666; font-size: 13px;">
                                        <?php echo nl2br($progres['deskripsi']); ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- FOOTER -->
                        <div class="progres-footer">
                            <strong>Pembaruan Terakhir:</strong> <?php echo date('d M Y H:i', strtotime($progres['updated_at'])); ?>
                        </div>
                    </div>
            <?php
                endwhile;
            else:
            ?>
                <div style="background: #f0f8f0; border-left: 4px solid #008000; padding: 20px; margin-top: 20px; text-align: center;">
                    <p style="color: #666; margin: 0;">✅ Tidak ada proyek aktif saat ini.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- PROYEK SELESAI -->
        <div role="tabpanel" class="tab-pane fade" id="progres-selesai">
            <?php 
            if($result_selesai->num_rows > 0):
                while($selesai = $result_selesai->fetch_assoc()):
            ?>
                    <div class="progres-card">
                        <!-- HEADER -->
                        <div style="background: #27ae60; color: white; padding: 15px;">
                            <h4 style="margin: 0 0 5px 0; font-weight: bold;">✅ <?php echo $selesai['nama_proyek']; ?></h4>
                            <span class="progres-status status-selesai">SELESAI</span>
                        </div>

                        <!-- BODY -->
                        <div class="progres-body">
                            <!-- FOTO PROYEK -->
                            <?php if($selesai['foto']): ?>
                                <div style="margin-bottom: 20px; text-align: center;">
                                    <img src="<?php echo $selesai['foto']; ?>" alt="<?php echo $selesai['nama_proyek']; ?>" style="max-width: 100%; height: auto; max-height: 400px; border-radius: 8px; box-shadow: 0 2px 8px rgba(39,174,96,0.15);">
                                </div>
                            <?php endif; ?>
                            
                            <div class="detail-progres">
                                <div class="detail-item">
                                    <span class="detail-label">📅 Tanggal Mulai</span>
                                    <span class="detail-value"><?php echo date('d M Y', strtotime($selesai['tgl_mulai'])); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">✓ Tanggal Selesai</span>
                                    <span class="detail-value"><?php echo date('d M Y', strtotime($selesai['tgl_selesai'])); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">💵 Total Anggaran</span>
                                    <span class="detail-value">Rp. <?php echo number_format($selesai['total_anggaran'], 0, ',', '.'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">💸 Total Realisasi</span>
                                    <span class="detail-value">Rp. <?php echo number_format($selesai['realisasi_anggaran'], 0, ',', '.'); ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="progres-footer">
                            Selesai pada: <?php echo date('d M Y', strtotime($selesai['tgl_selesai'])); ?>
                        </div>
                    </div>
            <?php
                endwhile;
            else:
            ?>
                <div style="background: #f0f8f0; border-left: 4px solid #008000; padding: 20px; margin-top: 20px; text-align: center;">
                    <p style="color: #666; margin: 0;">Belum ada proyek yang selesai.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Info tambahan -->
    <div style="background: #f0f8f0; border-left: 4px solid #008000; padding: 20px; margin-top: 30px;">
        <h4 style="color: #008000; margin-bottom: 10px;">🏛️ Tentang Pembangunan</h4>
        <p>Halaman ini menampilkan progres pembangunan dan renovasi Masjid. Update dilakukan secara berkala 
        untuk memberikan informasi terkini kepada jamaah mengenai perkembangan fasilitas masjid.</p>
    </div>
</div>

<script src="assets/jquery/jquery-2.1.4.min.js"></script>
<script src="assets/bootstrap/js/bootstrap.min.js"></script>
<?php include 'footer.php'; ?>
</body>
</html>

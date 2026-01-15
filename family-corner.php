<?php
/**
 * FAMILY CORNER
 * File: family-corner.php
 */

require_once 'config/config.php';
require_once 'config/koneksi.php';

// QUERY AMBIL ACARA YANG AKAN DATANG
$sql_upcoming = "SELECT * FROM family_corner WHERE tanggal_acara >= CURDATE() AND status = 'aktif' ORDER BY tanggal_acara ASC LIMIT 10";
$result_upcoming = $mysqli->query($sql_upcoming) or die($mysqli->error);

// QUERY AMBIL ACARA YANG SUDAH SELESAI
$sql_past = "SELECT * FROM family_corner WHERE tanggal_acara < CURDATE() ORDER BY tanggal_acara DESC LIMIT 10";
$result_past = $mysqli->query($sql_past) or die($mysqli->error);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Family Corner - Kegiatan Keluarga</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="dist/css/style.css">
    <style>
        .kegiatan-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,128,0,0.1);
            margin-bottom: 20px;
            border-left: 5px solid #008000;
            transition: all 0.3s ease;
        }
        .kegiatan-card:hover {
            box-shadow: 0 5px 15px rgba(0,128,0,0.2);
            transform: translateY(-3px);
        }
        .kegiatan-header {
            background: linear-gradient(135deg, #008000, #004d00);
            color: white;
            padding: 15px 20px;
        }
        .kegiatan-header h4 {
            margin: 0;
            font-weight: bold;
        }
        .kegiatan-body {
            padding: 20px;
        }
        .kegiatan-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }
        .info-item {
            padding: 10px;
            background: #f9f9f9;
            border-left: 3px solid #008000;
            border-radius: 3px;
        }
        .info-label {
            color: #008000;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
            display: block;
        }
        .info-value {
            color: #333;
            font-size: 14px;
            margin-top: 3px;
        }
        .kegiatan-deskripsi {
            padding: 15px;
            background: #f9f9f9;
            border-radius: 5px;
            margin: 15px 0;
            line-height: 1.6;
        }
        .daftar-button {
            display: inline-block;
            background: #008000;
            color: white;
            padding: 10px 25px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        .daftar-button:hover {
            background: #004d00;
            color: white;
            text-decoration: none;
        }
        .kategori-badge {
            display: inline-block;
            background: #008000;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-right: 10px;
        }
        .peserta-info {
            background: #e8f5e9;
            border-left: 3px solid #008000;
            padding: 10px;
            border-radius: 3px;
            margin: 10px 0;
            font-size: 12px;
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
        👨‍👩‍👧‍👦 FAMILY CORNER - KEGIATAN KELUARGA MASJID
    </h2>

    <!-- TAB -->
    <ul class="nav nav-tabs" role="tablist" style="border-bottom: 2px solid #008000;">
        <li role="presentation" class="active">
            <a href="#kegiatan-mendatang" aria-controls="kegiatan-mendatang" role="tab" data-toggle="tab" style="color: #008000; font-weight: bold;">
                📅 Kegiatan Mendatang
            </a>
        </li>
        <li role="presentation">
            <a href="#kegiatan-lampau" aria-controls="kegiatan-lampau" role="tab" data-toggle="tab" style="color: #666; font-weight: bold;">
                📸 Kegiatan Sebelumnya
            </a>
        </li>
    </ul>

    <!-- KEGIATAN MENDATANG -->
    <div class="tab-content">
        <div role="tabpanel" class="tab-pane fade in active" id="kegiatan-mendatang">
            <?php 
            if($result_upcoming->num_rows > 0):
                while($kegiatan = $result_upcoming->fetch_assoc()):
                    $tanggal = strtotime($kegiatan['tanggal_acara']);
                    $hari = array('Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu');
                    $hari_nama = $hari[date('w', $tanggal)];
                    $kuota_sisa = $kegiatan['kuota'] - $kegiatan['jumlah_peserta'];
            ?>
                    <div class="kegiatan-card">
                        <!-- HEADER -->
                        <div class="kegiatan-header">
                            <h4>🎉 <?php echo $kegiatan['nama_kegiatan']; ?></h4>
                        </div>

                        <!-- BODY -->
                        <div class="kegiatan-body">
                            <!-- KATEGORI -->
                            <div>
                                <span class="kategori-badge">
                                    <?php echo ucfirst($kegiatan['kategori']); ?>
                                </span>
                            </div>

                            <!-- INFO -->
                            <div class="kegiatan-info">
                                <div class="info-item">
                                    <span class="info-label">📆 Tanggal & Waktu</span>
                                    <span class="info-value">
                                        <?php echo $hari_nama . ', ' . date('d M Y', $tanggal); ?><br/>
                                        <?php echo date('H:i', strtotime($kegiatan['jam_mulai'])); ?> - 
                                        <?php echo date('H:i', strtotime($kegiatan['jam_selesai'])); ?> WIB
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">📍 Lokasi</span>
                                    <span class="info-value"><?php echo $kegiatan['lokasi']; ?></span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">👥 Peserta</span>
                                    <span class="info-value">
                                        <?php echo $kegiatan['jumlah_peserta']; ?> / <?php echo $kegiatan['kuota']; ?> 
                                        (Sisa: <?php echo max(0, $kuota_sisa); ?>)
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">💰 Biaya</span>
                                    <span class="info-value">
                                        <?php if($kegiatan['biaya'] == 0): ?>
                                            Gratis
                                        <?php else: ?>
                                            Rp. <?php echo number_format($kegiatan['biaya'], 0, ',', '.'); ?>
                                        <?php endif; ?>
                                    </span>
                                </div>
                            </div>

                            <!-- DESKRIPSI -->
                            <?php if($kegiatan['deskripsi']): ?>
                                <div class="kegiatan-deskripsi">
                                    <strong>Deskripsi:</strong><br/>
                                    <?php echo nl2br($kegiatan['deskripsi']); ?>
                                </div>
                            <?php endif; ?>

                            <!-- PESERTA INFO -->
                            <?php if($kuota_sisa > 0): ?>
                                <div class="peserta-info">
                                    ✅ Kuota masih tersedia (<?php echo $kuota_sisa; ?> tempat)
                                </div>
                                <a href="contact.php?ref=family-corner&kegiatan=<?php echo $kegiatan['id']; ?>" class="daftar-button">
                                    📝 Daftar Sekarang
                                </a>
                            <?php else: ?>
                                <div class="peserta-info" style="background: #ffebee; border-left-color: #f44336;">
                                    ❌ Kuota telah penuh
                                </div>
                            <?php endif; ?>

                            <!-- PIC -->
                            <?php if($kegiatan['penanggung_jawab']): ?>
                                <div style="margin-top: 15px; padding: 10px; background: #f0f8f0; border-radius: 3px; font-size: 12px;">
                                    <strong style="color: #008000;">Penanggung Jawab:</strong> <?php echo $kegiatan['penanggung_jawab']; ?>
                                    <?php if($kegiatan['nomor_telepon']): ?>
                                        <br/><a href="tel:<?php echo $kegiatan['nomor_telepon']; ?>" style="color: #008000; text-decoration: none;">
                                            📱 <?php echo $kegiatan['nomor_telepon']; ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
            <?php
                endwhile;
            else:
            ?>
                <div style="background: #f0f8f0; border-left: 4px solid #008000; padding: 20px; margin-top: 20px; text-align: center;">
                    <p style="color: #666; margin: 0;">Belum ada kegiatan keluarga yang dijadwalkan untuk saat ini.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- KEGIATAN SEBELUMNYA -->
        <div role="tabpanel" class="tab-pane fade" id="kegiatan-lampau">
            <?php 
            if($result_past->num_rows > 0):
                while($past = $result_past->fetch_assoc()):
                    $tanggal = strtotime($past['tanggal_acara']);
                    $hari = array('Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu');
                    $hari_nama = $hari[date('w', $tanggal)];
            ?>
                    <div class="kegiatan-card" style="opacity: 0.85;">
                        <div class="kegiatan-header" style="background: #999;">
                            <h4>✓ <?php echo $past['nama_kegiatan']; ?></h4>
                        </div>
                        <div class="kegiatan-body">
                            <div style="display: flex; gap: 20px;">
                                <div>
                                    <strong style="color: #008000;">Tanggal:</strong><br/>
                                    <?php echo $hari_nama . ', ' . date('d M Y', $tanggal); ?>
                                </div>
                                <div>
                                    <strong style="color: #008000;">Peserta:</strong><br/>
                                    <?php echo $past['jumlah_peserta']; ?> orang
                                </div>
                                <div>
                                    <strong style="color: #008000;">Lokasi:</strong><br/>
                                    <?php echo $past['lokasi']; ?>
                                </div>
                            </div>
                        </div>
                    </div>
            <?php
                endwhile;
            else:
            ?>
                <div style="background: #f0f8f0; border-left: 4px solid #008000; padding: 20px; margin-top: 20px; text-align: center;">
                    <p style="color: #666; margin: 0;">Belum ada riwayat kegiatan keluarga.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Info tambahan -->
    <div style="background: #f0f8f0; border-left: 4px solid #008000; padding: 20px; margin-top: 30px;">
        <h4 style="color: #008000; margin-bottom: 10px;">💚 Tentang Family Corner</h4>
        <p>Family Corner adalah program Masjid yang dirancang untuk mempererat ukhuwah dan mendekatkan keluarga 
        dalam jamaah Masjid. Berbagai kegiatan edukatif dan rekreasi disediakan untuk semua segmen usia keluarga.</p>
    </div>
</div>

<script src="assets/jquery/jquery-2.1.4.min.js"></script>
<script src="assets/bootstrap/js/bootstrap.min.js"></script>
<?php include 'footer.php'; ?>
</body>
</html>

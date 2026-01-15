<?php
/**
 * OPEN DONASI
 * File: open-donasi.php
 */

require_once 'config/config.php';
require_once 'config/koneksi.php';

// QUERY AMBIL DATA CAMPAIGN DONASI AKTIF
$sql_donasi = "SELECT * FROM open_donasi WHERE status = 'aktif' ORDER BY created_at DESC";
$result_donasi = $mysqli->query($sql_donasi) or die($mysqli->error);

// QUERY AMBIL TOTAL DONASI PER CAMPAIGN
$sql_total = "SELECT SUM(jumlah_donasi) as total_donasi FROM donatur WHERE campaign_id = %d";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Open Donasi</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="dist/css/style.css">
    <style>
        .campaign-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,128,0,0.1);
            margin-bottom: 25px;
            border-top: 4px solid #008000;
            transition: all 0.3s ease;
        }
        .campaign-card:hover {
            box-shadow: 0 5px 15px rgba(0,128,0,0.2);
        }
        .campaign-image {
            width: 100%;
            height: 250px;
            background: linear-gradient(135deg, #008000, #004d00);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 80px;
            color: white;
        }
        .campaign-header {
            padding: 20px;
            background: #f9f9f9;
            border-bottom: 2px solid #f0f0f0;
        }
        .campaign-header h3 {
            color: #008000;
            margin: 0 0 10px 0;
            font-weight: bold;
        }
        .campaign-header p {
            margin: 0;
            color: #666;
            font-size: 13px;
        }
        .campaign-body {
            padding: 20px;
        }
        .progress-container {
            margin: 20px 0;
        }
        .progress-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-weight: bold;
            color: #008000;
            font-size: 14px;
        }
        .progress-bar-custom {
            background: #f0f0f0;
            border-radius: 10px;
            height: 30px;
            overflow: hidden;
            border: 2px solid #008000;
        }
        .progress-fill {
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
        .campaign-info {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 15px;
            margin: 20px 0;
        }
        .info-box {
            background: #f9f9f9;
            padding: 12px;
            border-left: 3px solid #008000;
            border-radius: 3px;
            text-align: center;
        }
        .info-label {
            color: #666;
            font-size: 11px;
            text-transform: uppercase;
            display: block;
            margin-bottom: 5px;
        }
        .info-value {
            color: #008000;
            font-size: 14px;
            font-weight: bold;
        }
        .campaign-deskripsi {
            padding: 15px;
            background: #f0f8f0;
            border-radius: 5px;
            line-height: 1.6;
            margin: 15px 0;
            color: #333;
        }
        .metode-pembayaran {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .metode-pembayaran strong {
            color: #008000;
            display: block;
            margin-bottom: 10px;
        }
        .metode-item {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
            font-size: 13px;
        }
        .metode-item:last-child {
            border-bottom: none;
        }
        .donasi-button {
            display: inline-block;
            background: #008000;
            color: white;
            padding: 12px 30px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            margin-right: 10px;
            margin-bottom: 10px;
            border: none;
            cursor: pointer;
        }
        .donasi-button:hover {
            background: #004d00;
            color: white;
            text-decoration: none;
        }
        .campaign-footer {
            padding: 15px 20px;
            background: #f9f9f9;
            border-top: 1px solid #eee;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container" style="margin-top: 30px; margin-bottom: 30px;">
    <h2 style="color: #008000; text-align: center; margin-bottom: 10px;">
        💚 PROGRAM DONASI MASJID
    </h2>
    <p style="text-align: center; color: #666; margin-bottom: 30px;">
        Dukung pengembangan dan program Masjid dengan ikut berdonasi
    </p>

    <?php 
    if($result_donasi->num_rows > 0):
        while($campaign = $result_donasi->fetch_assoc()):
            // Hitung total donasi untuk campaign ini
            $sql_total_real = sprintf($sql_total, $campaign['id']);
            $result_total = $mysqli->query($sql_total_real);
            $total_row = $result_total->fetch_assoc();
            $total_terkumpul = $total_row['total_donasi'] ? $total_row['total_donasi'] : 0;
            $persentase = ($campaign['target_donasi'] > 0) ? round(($total_terkumpul / $campaign['target_donasi']) * 100, 0) : 0;
            $persentase = min(100, $persentase);
    ?>
        <div class="campaign-card">
            <!-- IMAGE -->
            <div class="campaign-image">
                <?php 
                $icons = array('pembangunan' => '🏗️', 'renovasi' => '🔧', 'alat' => '⚙️', 'sosial' => '❤️', 'pendidikan' => '📚');
                echo isset($icons[$campaign['kategori']]) ? $icons[$campaign['kategori']] : '💚';
                ?>
            </div>

            <!-- HEADER -->
            <div class="campaign-header">
                <h3><?php echo $campaign['nama_campaign']; ?></h3>
                <p><?php echo date('d M Y', strtotime($campaign['created_at'])); ?></p>
            </div>

            <!-- BODY -->
            <div class="campaign-body">
                <!-- INFO BOX -->
                <div class="campaign-info">
                    <div class="info-box">
                        <span class="info-label">💰 Target</span>
                        <span class="info-value">Rp. <?php echo number_format($campaign['target_donasi'], 0, ',', '.'); ?></span>
                    </div>
                    <div class="info-box">
                        <span class="info-label">✅ Terkumpul</span>
                        <span class="info-value" style="color: #27ae60;">Rp. <?php echo number_format($total_terkumpul, 0, ',', '.'); ?></span>
                    </div>
                    <div class="info-box">
                        <span class="info-label">📊 Persentase</span>
                        <span class="info-value"><?php echo $persentase; ?>%</span>
                    </div>
                </div>

                <!-- PROGRESS BAR -->
                <div class="progress-container">
                    <div class="progress-label">
                        <span>Progres Donasi</span>
                        <span><?php echo number_format($total_terkumpul, 0, ',', '.'); ?> dari Rp. <?php echo number_format($campaign['target_donasi'], 0, ',', '.'); ?></span>
                    </div>
                    <div class="progress-bar-custom">
                        <div class="progress-fill" style="width: <?php echo $persentase; ?>%;">
                            <?php if($persentase > 10) echo $persentase . '%'; ?>
                        </div>
                    </div>
                </div>

                <!-- DESKRIPSI -->
                <?php if($campaign['deskripsi']): ?>
                    <div class="campaign-deskripsi">
                        <?php echo nl2br($campaign['deskripsi']); ?>
                    </div>
                <?php endif; ?>

                <!-- METODE PEMBAYARAN -->
                <?php if($campaign['metode_pembayaran']): ?>
                    <div class="metode-pembayaran">
                        <strong>💳 Metode Pembayaran:</strong>
                        <?php 
                        $metodes = explode(',', $campaign['metode_pembayaran']);
                        foreach($metodes as $metode):
                            $metode = trim($metode);
                        ?>
                            <div class="metode-item">
                                <strong><?php echo ucfirst($metode); ?></strong>
                                <?php 
                                // Tampilkan detail berdasarkan metode
                                switch($metode):
                                    case 'transfer bank':
                                        echo '<br/>Hubungi pengurus untuk detail rekening';
                                        break;
                                    case 'tunai':
                                        echo '<br/>Langsung ke pengurus atau kotak donasi';
                                        break;
                                    case 'e-wallet':
                                        echo '<br/>Hubungi pengurus untuk nomor e-wallet';
                                        break;
                                endswitch;
                                ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- TOMBOL DONASI -->
                <div style="margin: 20px 0;">
                    <a href="contact.php?ref=donasi&campaign=<?php echo $campaign['id']; ?>" class="donasi-button">
                        ❤️ BERDONASI SEKARANG
                    </a>
                    <?php if($campaign['link_publikasi']): ?>
                        <a href="<?php echo $campaign['link_publikasi']; ?>" class="donasi-button" target="_blank" style="background: #666;">
                            📄 Informasi Lebih Lanjut
                        </a>
                    <?php endif; ?>
                </div>

                <!-- INFO PENDANA -->
                <?php if($campaign['penanggung_jawab']): ?>
                    <div style="padding: 10px; background: #f0f8f0; border-radius: 3px; font-size: 12px; margin-top: 15px;">
                        <strong style="color: #008000;">Penanggung Jawab:</strong><br/>
                        <?php echo $campaign['penanggung_jawab']; ?>
                        <?php if($campaign['nomor_kontak']): ?>
                            <br/><a href="tel:<?php echo $campaign['nomor_kontak']; ?>" style="color: #008000;">
                                📱 <?php echo $campaign['nomor_kontak']; ?>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- FOOTER -->
            <div class="campaign-footer">
                📝 Donasi Anda akan membantu pengembangan dan program Masjid.
            </div>
        </div>
    <?php
        endwhile;
    else:
    ?>
        <div style="background: #f0f8f0; border-left: 4px solid #008000; padding: 30px; margin-top: 20px; text-align: center; border-radius: 5px;">
            <h4 style="color: #008000; margin-bottom: 10px;">💚 Terima Kasih Atas Kepedulian Anda</h4>
            <p style="color: #666; margin: 0;">Saat ini belum ada program donasi aktif. Silakan hubungi pengurus Masjid untuk informasi lebih lanjut.</p>
        </div>
    <?php endif; ?>

    <!-- Info donasi -->
    <div style="background: #f0f8f0; border-left: 4px solid #008000; padding: 20px; margin-top: 30px; border-radius: 5px;">
        <h4 style="color: #008000; margin-bottom: 10px;">ℹ️ Tentang Program Donasi</h4>
        <p style="margin: 0;">Program donasi Masjid adalah wadah untuk jamaah yang ingin berkontribusi dalam pengembangan sarana dan program pelayanan Masjid. 
        Setiap donasi akan digunakan sebaik-baiknya untuk kemajuan dan keberkahan Masjid.</p>
    </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>

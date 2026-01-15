<?php
/**
 * DENAH MASJID
 * File: denah-masjid.php
 */

require_once 'config/config.php';
require_once 'config/koneksi.php';

// QUERY AMBIL DATA DENAH
$sql_denah = "SELECT * FROM denah_masjid WHERE status = 'aktif' ORDER BY urutan ASC";
$result_denah = $mysqli->query($sql_denah) or die($mysqli->error);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Denah Masjid</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="dist/css/style.css">
    <style>
        .denah-container {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,128,0,0.1);
        }
        .denah-image {
            width: 100%;
            height: auto;
            display: block;
            background: #f5f5f5;
        }
        .denah-info {
            padding: 20px;
            background: #f9f9f9;
            border-top: 3px solid #008000;
        }
        .denah-info h4 {
            color: #008000;
            margin-bottom: 10px;
            font-weight: bold;
        }
        .detail-denah {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 10px;
        }
        .detail-item {
            padding: 8px;
            background: white;
            border-left: 3px solid #008000;
            border-radius: 3px;
        }
        .detail-item label {
            color: #008000;
            font-weight: bold;
            font-size: 12px;
            display: block;
        }
        .detail-item value {
            color: #333;
            font-size: 14px;
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container" style="margin-top: 30px; margin-bottom: 30px;">
    <h2 style="color: #008000; text-align: center; margin-bottom: 30px;">
        🏛️ DENAH MASJID
    </h2>

    <div class="row">
        <?php 
        while($denah = $result_denah->fetch_assoc()): 
        ?>
            <div class="col-md-6 margin-bottom-20">
                <div class="denah-container">
                    <!-- Gambar denah -->
                    <?php if($denah['foto_denah']): ?>
                        <img src="images/<?php echo $denah['foto_denah']; ?>" alt="<?php echo $denah['nama_ruangan']; ?>" class="denah-image">
                    <?php else: ?>
                        <div style="width: 100%; height: 250px; background: linear-gradient(135deg, #008000, #004d00); display: flex; align-items: center; justify-content: center; color: white; font-size: 60px;">
                            🏢
                        </div>
                    <?php endif; ?>

                    <!-- Informasi denah -->
                    <div class="denah-info">
                        <h4><?php echo $denah['nama_ruangan']; ?></h4>
                        
                        <div class="detail-denah">
                            <div class="detail-item">
                                <label>Luas Ruangan</label>
                                <value><?php echo $denah['luas'] . ' m²'; ?></value>
                            </div>
                            <div class="detail-item">
                                <label>Kapasitas</label>
                                <value><?php echo $denah['kapasitas'] . ' orang'; ?></value>
                            </div>
                        </div>

                        <?php if($denah['deskripsi']): ?>
                            <p style="margin-top: 10px; color: #666; font-size: 13px;">
                                <?php echo $denah['deskripsi']; ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <!-- Info tambahan -->
    <div style="background: #f0f8f0; border-left: 4px solid #008000; padding: 20px; margin-top: 30px;">
        <h4 style="color: #008000; margin-bottom: 10px;">📐 Informasi Denah</h4>
        <p>Denah di atas menunjukkan tata letak ruangan-ruangan di Masjid. Setiap ruangan memiliki fungsi spesifik 
        untuk menunjang kegiatan ibadah dan kegiatan masjid lainnya.</p>
    </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>

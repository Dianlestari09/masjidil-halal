<?php
/**
 * STRUKTUR PENGURUS
 * File: struktur-pengurus.php
 */

require_once 'config/config.php';
require_once 'config/koneksi.php';

// QUERY AMBIL DATA PENGURUS
$sql_pengurus = "SELECT * FROM struktur_pengurus WHERE status_aktif = 1 ORDER BY urutan ASC";
$result_pengurus = $mysqli->query($sql_pengurus) or die($mysqli->error);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Struktur Pengurus Masjid</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="dist/css/style.css">
    <style>
        .struktur-card {
            background: #f9f9f9;
            border: 2px solid #008000;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            text-align: center;
            transition: all 0.3s ease;
        }
        .struktur-card:hover {
            box-shadow: 0 5px 15px rgba(0,128,0,0.3);
            transform: translateY(-5px);
        }
        .struktur-card h3 {
            color: #008000;
            font-weight: bold;
            margin-top: 10px;
        }
        .struktur-card p {
            color: #666;
            margin: 5px 0;
        }
        .struktur-foto {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: #008000;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 50px;
            margin: 0 auto 10px;
            overflow: hidden;
            border: 3px solid #008000;
        }
        .struktur-foto img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container" style="margin-top: 30px; margin-bottom: 30px;">
    <h2 style="color: #008000; text-align: center; margin-bottom: 30px;">
        👥 STRUKTUR PENGURUS MASJID
    </h2>

    <div class="row">
        <?php 
        $urutan = 1;
        while($pengurus = $result_pengurus->fetch_assoc()): 
        ?>
            <div class="col-md-6 col-lg-4">
                <div class="struktur-card">
                    <div class="struktur-foto">
                        <?php if($pengurus['foto']): ?>
                            <img src="<?php echo $pengurus['foto']; ?>" alt="<?php echo $pengurus['nama']; ?>">
                        <?php else: ?>
                            👤
                        <?php endif; ?>
                    </div>
                    <h4 style="color: #008000; font-weight: bold;"><?php echo $pengurus['jabatan']; ?></h4>
                    <h3><?php echo $pengurus['nama']; ?></h3>
                    
                    <?php if($pengurus['nomor_hp']): ?>
                        <p>📱 <a href="tel:<?php echo $pengurus['nomor_hp']; ?>"><?php echo $pengurus['nomor_hp']; ?></a></p>
                    <?php endif; ?>
                    
                    <?php if($pengurus['periode_awal']): ?>
                        <p style="font-size: 12px; color: #999;">
                            Periode: <?php echo $pengurus['periode_awal'] . ' - ' . $pengurus['periode_akhir']; ?>
                        </p>
                    <?php endif; ?>

                    <?php if($pengurus['deskripsi']): ?>
                        <p style="font-size: 13px; margin-top: 10px;"><?php echo $pengurus['deskripsi']; ?></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <!-- Informasi tambahan -->
    <div style="background: #f0f8f0; border-left: 4px solid #008000; padding: 20px; margin-top: 30px;">
        <h4 style="color: #008000; margin-bottom: 10px;">📋 Catatan Pengurus</h4>
        <p>Struktur pengurus masjid di atas menjalankan tugas untuk kemajuan dan keberkahan masjid. 
        Jika ada pertanyaan atau ingin berkomunikasi, silakan hubungi kontak yang tertera di atas.</p>
    </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>

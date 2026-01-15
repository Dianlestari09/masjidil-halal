<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== 1) {
    header('location:index.php');
    exit();
}
include 'header.php';
require_once '../config/koneksi.php';

// AMBIL STATISTIK
$stat_berita = $mysqli->query("SELECT COUNT(*) as total FROM article")->fetch_assoc()['total'];
$stat_kategori = $mysqli->query("SELECT COUNT(*) as total FROM category")->fetch_assoc()['total'];
$stat_pengurus = $mysqli->query("SELECT COUNT(*) as total FROM struktur_pengurus WHERE status_aktif = 1")->fetch_assoc()['total'];
$stat_jadwal = $mysqli->query("SELECT COUNT(*) as total FROM jadwal_imam")->fetch_assoc()['total'];
$stat_donasi = $mysqli->query("SELECT COUNT(*) as total FROM open_donasi WHERE status = 'aktif'")->fetch_assoc()['total'];
$stat_pesan = $mysqli->query("SELECT COUNT(*) as total FROM pesan")->fetch_assoc()['total'];
?>
<div class="container-fluid body">
    <div class="row">
        <div class="col-lg-2 sidebar">
            <?php include 'sidebar.php'; ?>
        </div>
        <div class="col-lg-10 main-content">
            <div class="panel panel-default">
                <div class="panel-body" style="padding-bottom: 10px;">
                    <h2 class="page-header">Selamat datang, <strong><?php echo htmlspecialchars($_SESSION['nm_author']); ?></strong></h2>
                    <p style="color: #666; margin-bottom: 30px;">📅 <?php echo date('l, d F Y', strtotime('now')); ?></p>

                    <!-- STATISTIK SECTION -->
                    <div class="row" style="margin-bottom: 40px;">
                        <h3 style="border-bottom: 2px solid #008000; padding-bottom: 10px; margin-left: 15px; color: #008000;">📊 Statistik Dashboard</h3>
                        
                        <div class="col-md-2 col-sm-4 col-xs-6" style="margin-bottom: 15px;">
                            <div style="background: linear-gradient(135deg, #008000 0%, #006600 100%); padding: 20px; border-radius: 8px; color: white; text-align: center; box-shadow: 0 4px 8px rgba(0,128,0,0.2);">
                                <h3 style="margin: 0; font-size: 32px; color: white;"><?php echo $stat_berita; ?></h3>
                                <p style="margin: 8px 0 0 0; font-size: 14px;">📰 Berita</p>
                            </div>
                        </div>

                        <div class="col-md-2 col-sm-4 col-xs-6" style="margin-bottom: 15px;">
                            <div style="background: linear-gradient(135deg, #00a652 0%, #008000 100%); padding: 20px; border-radius: 8px; color: white; text-align: center; box-shadow: 0 4px 8px rgba(0,128,0,0.2);">
                                <h3 style="margin: 0; font-size: 32px; color: white;"><?php echo $stat_kategori; ?></h3>
                                <p style="margin: 8px 0 0 0; font-size: 14px;">📁 Kategori</p>
                            </div>
                        </div>

                        <div class="col-md-2 col-sm-4 col-xs-6" style="margin-bottom: 15px;">
                            <div style="background: linear-gradient(135deg, #009959 0%, #006600 100%); padding: 20px; border-radius: 8px; color: white; text-align: center; box-shadow: 0 4px 8px rgba(0,128,0,0.2);">
                                <h3 style="margin: 0; font-size: 32px; color: white;"><?php echo $stat_pengurus; ?></h3>
                                <p style="margin: 8px 0 0 0; font-size: 14px;">👥 Pengurus</p>
                            </div>
                        </div>

                        <div class="col-md-2 col-sm-4 col-xs-6" style="margin-bottom: 15px;">
                            <div style="background: linear-gradient(135deg, #00c85f 0%, #008000 100%); padding: 20px; border-radius: 8px; color: white; text-align: center; box-shadow: 0 4px 8px rgba(0,128,0,0.2);">
                                <h3 style="margin: 0; font-size: 32px; color: white;"><?php echo $stat_jadwal; ?></h3>
                                <p style="margin: 8px 0 0 0; font-size: 14px;">📅 Jadwal</p>
                            </div>
                        </div>

                        <div class="col-md-2 col-sm-4 col-xs-6" style="margin-bottom: 15px;">
                            <div style="background: linear-gradient(135deg, #00b359 0%, #006600 100%); padding: 20px; border-radius: 8px; color: white; text-align: center; box-shadow: 0 4px 8px rgba(0,128,0,0.2);">
                                <h3 style="margin: 0; font-size: 32px; color: white;"><?php echo $stat_donasi; ?></h3>
                                <p style="margin: 8px 0 0 0; font-size: 14px;">🎁 Donasi</p>
                            </div>
                        </div>

                        <div class="col-md-2 col-sm-4 col-xs-6" style="margin-bottom: 15px;">
                            <div style="background: linear-gradient(135deg, #00a652 0%, #004d00 100%); padding: 20px; border-radius: 8px; color: white; text-align: center; box-shadow: 0 4px 8px rgba(0,128,0,0.2);">
                                <h3 style="margin: 0; font-size: 32px; color: white;"><?php echo $stat_pesan; ?></h3>
                                <p style="margin: 8px 0 0 0; font-size: 14px;">💬 Pesan Baru</p>
                            </div>
                        </div>
                    </div>

                    <!-- QUICK ACCESS SECTION -->
                    <div class="row" style="margin-top: -60px; margin-bottom: 0;">
                        <h3 style="border-bottom: 2px solid #008000; padding-bottom: 10px; margin-left: 15px; margin-bottom: 20px; color: #008000;">⚡ Akses Cepat</h3>
                        
                        <div class="col-md-3 col-sm-6" style="margin-bottom: 20px;">
                            <a href="berita.php" style="text-decoration: none;">
                                <div style="background: white; border: 2px solid #008000; padding: 20px; border-radius: 8px; text-align: center; transition: all 0.3s; cursor: pointer;" onmouseover="this.style.boxShadow='0 8px 16px rgba(0,128,0,0.2)'; this.style.transform='translateY(-5px)';" onmouseout="this.style.boxShadow='none'; this.style.transform='translateY(0)';">
                                    <div style="font-size: 40px; margin-bottom: 10px;">📰</div>
                                    <h4 style="color: #008000; margin: 0;">Kelola Berita</h4>
                                    <p style="color: #666; font-size: 12px; margin: 5px 0 0 0;">Tambah/Edit Berita</p>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3 col-sm-6" style="margin-bottom: 20px;">
                            <a href="pengurus-admin.php" style="text-decoration: none;">
                                <div style="background: white; border: 2px solid #008000; padding: 20px; border-radius: 8px; text-align: center; transition: all 0.3s; cursor: pointer;" onmouseover="this.style.boxShadow='0 8px 16px rgba(0,128,0,0.2)'; this.style.transform='translateY(-5px)';" onmouseout="this.style.boxShadow='none'; this.style.transform='translateY(0)';">
                                    <div style="font-size: 40px; margin-bottom: 10px;">👥</div>
                                    <h4 style="color: #008000; margin: 0;">Pengurus</h4>
                                    <p style="color: #666; font-size: 12px; margin: 5px 0 0 0;">Kelola Struktur</p>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3 col-sm-6" style="margin-bottom: 20px;">
                            <a href="pesan.php" style="text-decoration: none;">
                                <div style="background: white; border: 2px solid #008000; padding: 20px; border-radius: 8px; text-align: center; transition: all 0.3s; cursor: pointer;" onmouseover="this.style.boxShadow='0 8px 16px rgba(0,128,0,0.2)'; this.style.transform='translateY(-5px)';" onmouseout="this.style.boxShadow='none'; this.style.transform='translateY(0)';">
                                    <div style="font-size: 40px; margin-bottom: 10px;">💬</div>
                                    <h4 style="color: #008000; margin: 0;">Pesan</h4>
                                    <p style="color: #666; font-size: 12px; margin: 5px 0 0 0;">Lihat Pesan Masuk</p>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3 col-sm-6" style="margin-bottom: 20px;">
                            <a href="donasi-admin.php" style="text-decoration: none;">
                                <div style="background: white; border: 2px solid #008000; padding: 20px; border-radius: 8px; text-align: center; transition: all 0.3s; cursor: pointer;" onmouseover="this.style.boxShadow='0 8px 16px rgba(0,128,0,0.2)'; this.style.transform='translateY(-5px)';" onmouseout="this.style.boxShadow='none'; this.style.transform='translateY(0)';">
                                    <div style="font-size: 40px; margin-bottom: 10px;">🎁</div>
                                    <h4 style="color: #008000; margin: 0;">Donasi</h4>
                                    <p style="color: #666; font-size: 12px; margin: 5px 0 0 0;">Kelola Kampanye</p>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- INFO BOX -->
                    <div class="row" style="margin-top: 0; margin-bottom: 0;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FOOTER ADMIN -->
<div style="background: #008000; padding: 20px; text-align: center; color: white; font-size: 13px; margin-top: 0;">
    <p style="margin: 0;">&copy; <?php echo date('Y'); ?> KKM 14 Abhinaya Seva UIN Maulana Malik Ibrahim Malang. All rights reserved.</p>
</div>

</body>
</html>

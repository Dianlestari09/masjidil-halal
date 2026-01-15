<?php
/**
 * Modul Fitur-Fitur Masjid
 * Menampilkan widget fitur masjid di homepage
 */

require_once 'config/config.php';
require_once 'config/koneksi.php';

// Get data waktu sholat hari ini
$hari = array('Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu');
$hari_nama = $hari[date('w')];
$sql_sholat = "SELECT * FROM waktu_sholat WHERE hari = '$hari_nama' LIMIT 1";
$result_sholat = @$mysqli->query($sql_sholat);
$sholat = $result_sholat ? $result_sholat->fetch_assoc() : null;

// Get data kampanye donasi aktif
$sql_donasi = "SELECT * FROM open_donasi WHERE status = 'aktif' LIMIT 3";
$result_donasi = @$mysqli->query($sql_donasi);

// Get data kegiatan mendatang
$sql_kegiatan = "SELECT * FROM family_corner WHERE tanggal_acara >= CURDATE() AND status = 'aktif' LIMIT 3";
$result_kegiatan = @$mysqli->query($sql_kegiatan);
?>

<!-- FITUR MASJID DASHBOARD -->
<div class="container" style="margin-bottom: 40px;">
    <div class="row">
        <!-- SECTION 1: JADWAL SHOLAT -->
        <div class="col-md-6" style="margin-bottom: 30px;">
            <div class="panel panel-primary" style="border-color: #008000;">
                <div class="panel-heading" style="background: #008000; border-color: #008000;">
                    <h4 class="panel-title">
                        <i class="fa fa-clock-o"></i> Jadwal Sholat Hari Ini
                    </h4>
                </div>
                <div class="panel-body">
                    <?php if($sholat): ?>
                        <div style="text-align: center; margin-bottom: 15px;">
                            <strong style="font-size: 16px; color: #008000;"><?php echo $hari_nama; ?></strong>
                        </div>
                        <div class="row" style="text-align: center;">
                            <div class="col-xs-6 col-sm-4" style="margin-bottom: 15px;">
                                <div style="background: #008000; color: white; padding: 15px; border-radius: 5px;">
                                    <div style="font-size: 11px; font-weight: bold;">SUBUH</div>
                                    <div style="font-size: 18px; font-weight: bold; margin: 5px 0;"><?php echo $sholat['subuh']; ?></div>
                                </div>
                            </div>
                            <div class="col-xs-6 col-sm-4" style="margin-bottom: 15px;">
                                <div style="background: #004d00; color: white; padding: 15px; border-radius: 5px;">
                                    <div style="font-size: 11px; font-weight: bold;">DZUHUR</div>
                                    <div style="font-size: 18px; font-weight: bold; margin: 5px 0;"><?php echo $sholat['dzuhur']; ?></div>
                                </div>
                            </div>
                            <div class="col-xs-6 col-sm-4" style="margin-bottom: 15px;">
                                <div style="background: #006600; color: white; padding: 15px; border-radius: 5px;">
                                    <div style="font-size: 11px; font-weight: bold;">ASHAR</div>
                                    <div style="font-size: 18px; font-weight: bold; margin: 5px 0;"><?php echo $sholat['ashar']; ?></div>
                                </div>
                            </div>
                            <div class="col-xs-6 col-sm-4" style="margin-bottom: 15px;">
                                <div style="background: #ff6600; color: white; padding: 15px; border-radius: 5px;">
                                    <div style="font-size: 11px; font-weight: bold;">MAGRIB</div>
                                    <div style="font-size: 18px; font-weight: bold; margin: 5px 0;"><?php echo $sholat['magrib']; ?></div>
                                </div>
                            </div>
                            <div class="col-xs-6 col-sm-4" style="margin-bottom: 15px;">
                                <div style="background: #333; color: white; padding: 15px; border-radius: 5px;">
                                    <div style="font-size: 11px; font-weight: bold;">ISYA</div>
                                    <div style="font-size: 18px; font-weight: bold; margin: 5px 0;"><?php echo $sholat['isya']; ?></div>
                                </div>
                            </div>
                        </div>
                        <div style="text-align: center; margin-top: 15px;">
                            <a href="waktu-sholat.php" class="btn btn-sm" style="background: #008000; color: white; border-color: #008000;">
                                <i class="fa fa-arrow-right"></i> Lihat Jadwal Lengkap
                            </a>
                        </div>
                    <?php else: ?>
                        <p style="text-align: center; color: #999;">Data jadwal sholat belum tersedia</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- SECTION 2: INFO CEPAT MASJID -->
        <div class="col-md-6" style="margin-bottom: 30px;">
            <div class="panel panel-primary" style="border-color: #008000;">
                <div class="panel-heading" style="background: #008000; border-color: #008000;">
                    <h4 class="panel-title">
                        <i class="fa fa-info-circle"></i> Info Masjid
                    </h4>
                </div>
                <div class="panel-body">
                    <div class="list-group" style="border: none;">
                        <a href="waktu-sholat.php" class="list-group-item" style="border-left: 3px solid #008000;">
                            <i class="fa fa-clock-o" style="color: #008000; margin-right: 10px;"></i>
                            <strong>Jadwal Waktu Sholat</strong>
                            <span class="pull-right"><i class="fa fa-chevron-right"></i></span>
                        </a>
                        <a href="jadwal-imam.php" class="list-group-item" style="border-left: 3px solid #008000;">
                            <i class="fa fa-calendar" style="color: #008000; margin-right: 10px;"></i>
                            <strong>Jadwal Imam & Khutbah</strong>
                            <span class="pull-right"><i class="fa fa-chevron-right"></i></span>
                        </a>
                        <a href="struktur-pengurus.php" class="list-group-item" style="border-left: 3px solid #008000;">
                            <i class="fa fa-users" style="color: #008000; margin-right: 10px;"></i>
                            <strong>Struktur Pengurus</strong>
                            <span class="pull-right"><i class="fa fa-chevron-right"></i></span>
                        </a>
                        <a href="denah-masjid.php" class="list-group-item" style="border-left: 3px solid #008000;">
                            <i class="fa fa-building" style="color: #008000; margin-right: 10px;"></i>
                            <strong>Denah Masjid</strong>
                            <span class="pull-right"><i class="fa fa-chevron-right"></i></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ROW 2: CAMPAIGN DONASI & KEGIATAN -->
    <div class="row">
        <!-- CAMPAIGN DONASI -->
        <div class="col-md-6" style="margin-bottom: 30px;">
            <div class="panel panel-primary" style="border-color: #008000;">
                <div class="panel-heading" style="background: #008000; border-color: #008000;">
                    <h4 class="panel-title">
                        <i class="fa fa-heart"></i> Campaign Donasi Aktif
                    </h4>
                </div>
                <div class="panel-body" style="padding: 0;">
                    <?php 
                    if($result_donasi->num_rows > 0):
                        while($campaign = $result_donasi->fetch_assoc()):
                            // Hitung total donasi
                            $sql_total = "SELECT SUM(jumlah_donasi) as total FROM donatur WHERE campaign_id = ".$campaign['id'];
                            $res = $mysqli->query($sql_total);
                            $row = $res->fetch_assoc();
                            $total_terkumpul = $row['total'] ? $row['total'] : 0;
                            $persentase = ($campaign['target_donasi'] > 0) ? round(($total_terkumpul / $campaign['target_donasi']) * 100, 0) : 0;
                    ?>
                        <div style="padding: 15px; border-bottom: 1px solid #eee;">
                            <h5 style="margin: 0 0 10px 0; color: #008000; font-weight: bold;">
                                <?php echo $campaign['nama_campaign']; ?>
                            </h5>
                            <div style="background: #f0f0f0; border-radius: 10px; height: 15px; overflow: hidden; margin-bottom: 5px;">
                                <div style="background: #008000; height: 100%; width: <?php echo min(100, $persentase); ?>%;"></div>
                            </div>
                            <div style="font-size: 11px; color: #666;">
                                Rp. <?php echo number_format($total_terkumpul, 0, ',', '.'); ?> / 
                                Rp. <?php echo number_format($campaign['target_donasi'], 0, ',', '.'); ?> 
                                <strong style="color: #008000;"><?php echo $persentase; ?>%</strong>
                            </div>
                        </div>
                    <?php 
                        endwhile;
                    else:
                    ?>
                        <div style="padding: 20px; text-align: center; color: #999;">
                            <p>Belum ada campaign donasi aktif</p>
                        </div>
                    <?php endif; ?>
                    <div style="padding: 15px; background: #f9f9f9; text-align: center;">
                        <a href="open-donasi.php" class="btn btn-sm" style="background: #008000; color: white; border-color: #008000;">
                            <i class="fa fa-heart"></i> Lihat Semua Donasi
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- KEGIATAN KELUARGA -->
        <div class="col-md-6" style="margin-bottom: 30px;">
            <div class="panel panel-primary" style="border-color: #008000;">
                <div class="panel-heading" style="background: #008000; border-color: #008000;">
                    <h4 class="panel-title">
                        <i class="fa fa-smile-o"></i> Kegiatan Family Corner
                    </h4>
                </div>
                <div class="panel-body" style="padding: 0;">
                    <?php 
                    if($result_kegiatan->num_rows > 0):
                        while($kegiatan = $result_kegiatan->fetch_assoc()):
                            $tanggal = strtotime($kegiatan['tanggal_acara']);
                    ?>
                        <div style="padding: 15px; border-bottom: 1px solid #eee;">
                            <h5 style="margin: 0 0 5px 0; color: #008000; font-weight: bold;">
                                <?php echo $kegiatan['nama_kegiatan']; ?>
                            </h5>
                            <div style="font-size: 12px; color: #666;">
                                <i class="fa fa-calendar"></i> <?php echo date('d M Y', $tanggal); ?><br/>
                                <i class="fa fa-map-marker"></i> <?php echo $kegiatan['lokasi']; ?>
                            </div>
                        </div>
                    <?php 
                        endwhile;
                    else:
                    ?>
                        <div style="padding: 20px; text-align: center; color: #999;">
                            <p>Belum ada kegiatan mendatang</p>
                        </div>
                    <?php endif; ?>
                    <div style="padding: 15px; background: #f9f9f9; text-align: center;">
                        <a href="family-corner.php" class="btn btn-sm" style="background: #008000; color: white; border-color: #008000;">
                            <i class="fa fa-arrow-right"></i> Lihat Semua Kegiatan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ROW 3: FITUR TAMBAHAN -->
    <div class="row">
        <div class="col-md-12" style="margin-bottom: 30px;">
            <h4 style="color: #008000; border-bottom: 2px solid #008000; padding-bottom: 10px;">
                <i class="fa fa-bars"></i> Fitur Lainnya
            </h4>
            <div class="row">
                <div class="col-xs-6 col-sm-3" style="margin-bottom: 15px;">
                    <a href="progres-pembangunan.php" style="text-decoration: none;">
                        <div style="background: white; border: 1px solid #e0e0e0; border-radius: 5px; padding: 20px; text-align: center; transition: all 0.3s; cursor: pointer;"
                             onmouseover="this.style.boxShadow='0 5px 15px rgba(0,128,0,0.2)'; this.style.borderColor='#008000';"
                             onmouseout="this.style.boxShadow=''; this.style.borderColor='#e0e0e0';">
                            <i class="fa fa-wrench" style="font-size: 30px; color: #008000; margin-bottom: 10px;"></i>
                            <div style="color: #008000; font-weight: bold; margin-top: 10px;">Progres<br/>Pembangunan</div>
                        </div>
                    </a>
                </div>
                <div class="col-xs-6 col-sm-3" style="margin-bottom: 15px;">
                    <a href="keuangan-masjid.php" style="text-decoration: none;">
                        <div style="background: white; border: 1px solid #e0e0e0; border-radius: 5px; padding: 20px; text-align: center; transition: all 0.3s; cursor: pointer;"
                             onmouseover="this.style.boxShadow='0 5px 15px rgba(0,128,0,0.2)'; this.style.borderColor='#008000';"
                             onmouseout="this.style.boxShadow=''; this.style.borderColor='#e0e0e0';">
                            <i class="fa fa-money" style="font-size: 30px; color: #008000; margin-bottom: 10px;"></i>
                            <div style="color: #008000; font-weight: bold; margin-top: 10px;">Laporan<br/>Keuangan</div>
                        </div>
                    </a>
                </div>
                <div class="col-xs-6 col-sm-3" style="margin-bottom: 15px;">
                    <a href="denah-masjid.php" style="text-decoration: none;">
                        <div style="background: white; border: 1px solid #e0e0e0; border-radius: 5px; padding: 20px; text-align: center; transition: all 0.3s; cursor: pointer;"
                             onmouseover="this.style.boxShadow='0 5px 15px rgba(0,128,0,0.2)'; this.style.borderColor='#008000';"
                             onmouseout="this.style.boxShadow=''; this.style.borderColor='#e0e0e0';">
                            <i class="fa fa-building" style="font-size: 30px; color: #008000; margin-bottom: 10px;"></i>
                            <div style="color: #008000; font-weight: bold; margin-top: 10px;">Denah<br/>Masjid</div>
                        </div>
                    </a>
                </div>
                <div class="col-xs-6 col-sm-3" style="margin-bottom: 15px;">
                    <a href="struktur-pengurus.php" style="text-decoration: none;">
                        <div style="background: white; border: 1px solid #e0e0e0; border-radius: 5px; padding: 20px; text-align: center; transition: all 0.3s; cursor: pointer;"
                             onmouseover="this.style.boxShadow='0 5px 15px rgba(0,128,0,0.2)'; this.style.borderColor='#008000';"
                             onmouseout="this.style.boxShadow=''; this.style.borderColor='#e0e0e0';">
                            <i class="fa fa-users" style="font-size: 30px; color: #008000; margin-bottom: 10px;"></i>
                            <div style="color: #008000; font-weight: bold; margin-top: 10px;">Struktur<br/>Pengurus</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

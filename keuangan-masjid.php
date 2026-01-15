<?php
/**
 * KEUANGAN MASJID
 * File: keuangan-masjid.php
 */

require_once 'config/config.php';
require_once 'config/koneksi.php';

// GET TAHUN BERJALAN
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');

// QUERY TOTAL PEMASUKAN DAN PENGELUARAN
$sql_ringkas = "SELECT 
    SUM(CASE WHEN jenis = 'pemasukan' THEN jumlah ELSE 0 END) as total_pemasukan,
    SUM(CASE WHEN jenis = 'pengeluaran' THEN jumlah ELSE 0 END) as total_pengeluaran
    FROM keuangan_masjid 
    WHERE YEAR(tanggal) = $tahun AND MONTH(tanggal) = $bulan";
$result_ringkas = $mysqli->query($sql_ringkas);
$ringkas = $result_ringkas->fetch_assoc();

$total_masuk = $ringkas['total_pemasukan'] ? $ringkas['total_pemasukan'] : 0;
$total_keluar = $ringkas['total_pengeluaran'] ? $ringkas['total_pengeluaran'] : 0;
$saldo = $total_masuk - $total_keluar;

// QUERY DATA KEUANGAN DETAIL
$sql_detail = "SELECT * FROM keuangan_masjid 
    WHERE YEAR(tanggal) = $tahun AND MONTH(tanggal) = $bulan
    ORDER BY tanggal DESC, id DESC";
$result_detail = $mysqli->query($sql_detail) or die($mysqli->error);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Keuangan Masjid</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="dist/css/style.css">
    <style>
        .ringkas-box {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,128,0,0.1);
            text-align: center;
            border-top: 4px solid #008000;
        }
        .ringkas-label {
            color: #666;
            font-size: 12px;
            text-transform: uppercase;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .ringkas-nilai {
            color: #008000;
            font-size: 24px;
            font-weight: bold;
        }
        .detail-table {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,128,0,0.1);
        }
        .detail-table table {
            margin: 0;
        }
        .detail-table th {
            background: #008000;
            color: white;
            padding: 12px;
            font-weight: bold;
            border: none;
        }
        .detail-table td {
            padding: 12px;
            border-bottom: 1px solid #f0f0f0;
        }
        .detail-table tr:hover {
            background: #f9f9f9;
        }
        .jenis-masuk {
            color: #27ae60;
            font-weight: bold;
        }
        .jenis-keluar {
            color: #e74c3c;
            font-weight: bold;
        }
        .filter-box {
            background: #f9f9f9;
            padding: 15px;
            border-left: 4px solid #008000;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .filter-box form {
            margin: 0;
        }
        .filter-box select {
            border-color: #008000;
        }
        .filter-box select:focus {
            border-color: #008000;
            box-shadow: 0 0 0 0.2rem rgba(0,128,0,0.25);
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container" style="margin-top: 30px; margin-bottom: 30px;">
    <h2 style="color: #008000; text-align: center; margin-bottom: 30px;">
        💰 LAPORAN KEUANGAN MASJID
    </h2>

    <!-- FILTER -->
    <div class="filter-box">
        <form method="get" class="form-inline">
            <div class="form-group" style="margin-right: 15px;">
                <label for="bulan" style="margin-right: 10px; color: #008000; font-weight: bold;">Bulan:</label>
                <select name="bulan" id="bulan" class="form-control" style="width: 150px;">
                    <?php 
                    $bulan_nama = array('','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
                    for($i = 1; $i <= 12; $i++): 
                    ?>
                        <option value="<?php echo $i; ?>" <?php echo ($i == $bulan) ? 'selected' : ''; ?>>
                            <?php echo $bulan_nama[$i]; ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="form-group" style="margin-right: 15px;">
                <label for="tahun" style="margin-right: 10px; color: #008000; font-weight: bold;">Tahun:</label>
                <select name="tahun" id="tahun" class="form-control" style="width: 120px;">
                    <?php 
                    for($i = date('Y'); $i >= date('Y')-5; $i--): 
                    ?>
                        <option value="<?php echo $i; ?>" <?php echo ($i == $tahun) ? 'selected' : ''; ?>>
                            <?php echo $i; ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary" style="background: #008000; border-color: #008000;">
                🔍 Tampilkan
            </button>
        </form>
    </div>

    <!-- RINGKASAN KEUANGAN -->
    <div class="row">
        <div class="col-md-4">
            <div class="ringkas-box">
                <div class="ringkas-label">📊 Total Pemasukan</div>
                <div class="ringkas-nilai">Rp. <?php echo number_format($total_masuk, 0, ',', '.'); ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="ringkas-box">
                <div class="ringkas-label">📉 Total Pengeluaran</div>
                <div class="ringkas-nilai" style="color: #e74c3c;">Rp. <?php echo number_format($total_keluar, 0, ',', '.'); ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="ringkas-box">
                <div class="ringkas-label">💎 Saldo</div>
                <div class="ringkas-nilai" style="color: <?php echo ($saldo >= 0) ? '#27ae60' : '#e74c3c'; ?>;">
                    Rp. <?php echo number_format($saldo, 0, ',', '.'); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- DETAIL TRANSAKSI -->
    <h4 style="color: #008000; margin-top: 30px; margin-bottom: 15px; font-weight: bold;">📋 Detail Transaksi</h4>
    
    <div class="detail-table">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                    <th>Kategori</th>
                    <th>Jenis</th>
                    <th style="text-align: right;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if($result_detail->num_rows > 0):
                    while($transaksi = $result_detail->fetch_assoc()):
                        $jenis_class = ($transaksi['jenis'] == 'pemasukan') ? 'jenis-masuk' : 'jenis-keluar';
                        $jenis_icon = ($transaksi['jenis'] == 'pemasukan') ? '➕' : '➖';
                        $jumlah_warna = ($transaksi['jenis'] == 'pemasukan') ? '#27ae60' : '#e74c3c';
                ?>
                    <tr>
                        <td style="font-weight: bold;"><?php echo date('d/m/Y', strtotime($transaksi['tanggal'])); ?></td>
                        <td><?php echo $transaksi['keterangan']; ?></td>
                        <td><span style="background: #f0f0f0; padding: 3px 8px; border-radius: 3px; font-size: 11px;"><?php echo ucwords(str_replace('_', ' ', $transaksi['kategori'])); ?></span></td>
                        <td><span class="<?php echo $jenis_class; ?>"><?php echo $jenis_icon . ' ' . ucfirst($transaksi['jenis']); ?></span></td>
                        <td style="text-align: right; color: <?php echo $jumlah_warna; ?>; font-weight: bold;">
                            Rp. <?php echo number_format($transaksi['jumlah'], 0, ',', '.'); ?>
                        </td>
                    </tr>
                <?php
                    endwhile;
                else:
                ?>
                    <tr>
                        <td colspan="5" style="text-align: center; color: #999; padding: 20px;">
                            Belum ada transaksi untuk periode ini
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Info tambahan -->
    <div style="background: #f0f8f0; border-left: 4px solid #008000; padding: 20px; margin-top: 30px;">
        <h4 style="color: #008000; margin-bottom: 10px;">💬 Catatan</h4>
        <p>Laporan keuangan masjid ini menunjukkan transparansi keuangan masjid kepada jamaah. 
        Semua transaksi dicatat dengan jelas untuk menjaga kepercayaan dan akuntabilitas.</p>
    </div>
</div>

<script src="assets/jquery/jquery-2.1.4.min.js"></script>
<script src="assets/bootstrap/js/bootstrap.min.js"></script>
<?php include 'footer.php'; ?>
</body>
</html>

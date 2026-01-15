<?php
/**
 * ADMIN KEUANGAN MASJID
 * File: admin/keuangan-admin.php
 */

session_start();
require_once '../config/config.php';
require_once '../config/koneksi.php';

if(!isset($_SESSION['admin']) || $_SESSION['admin'] !== 1){
    header('Location: index.php');
    exit;
}

include 'header.php';

// PROSES FORM
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $aksi = $_POST['aksi'];
    
    if($aksi == 'tambah'){
        $tanggal = $_POST['tanggal'];
        $jenis = $_POST['jenis'];
        $kategori = $mysqli->real_escape_string($_POST['kategori']);
        $sumber_tujuan = $mysqli->real_escape_string($_POST['sumber_tujuan']);
        $jumlah = $_POST['jumlah'];
        $keterangan = $mysqli->real_escape_string($_POST['keterangan']);
        $dicatat_oleh = $_SESSION['username'];
        
        // Cek duplikat
        $check_sql = "SELECT id FROM keuangan_masjid WHERE tanggal='$tanggal' AND jenis='$jenis' AND kategori='$kategori' AND sumber_tujuan='$sumber_tujuan' AND jumlah=$jumlah";
        $check_result = $mysqli->query($check_sql);
        if($check_result->num_rows > 0){
            echo "<script>alert('Transaksi dengan data yang sama sudah ada!'); location.href='keuangan-admin.php';</script>";
            exit;
        }
        
        $sql_insert = "INSERT INTO keuangan_masjid (tanggal, jenis, kategori, sumber_tujuan, jumlah, keterangan, dicatat_oleh) 
                       VALUES ('$tanggal', '$jenis', '$kategori', '$sumber_tujuan', $jumlah, '$keterangan', '$dicatat_oleh')";
        
        if($mysqli->query($sql_insert)){
            echo "<script>alert('Transaksi berhasil ditambahkan!'); location.href='keuangan-admin.php';</script>";
            exit;
        } else {
            echo "<script>alert('Error: " . $mysqli->error . "');</script>";
        }
    }
    elseif($aksi == 'hapus'){
        $id = $_POST['id'];
        if($mysqli->query("DELETE FROM keuangan_masjid WHERE id=$id")){
            echo "<script>alert('Transaksi berhasil dihapus!'); location.href='keuangan-admin.php';</script>";
            exit;
        }
    }
}

// GET DATA
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Ubah bulan dari format "01" menjadi integer 1
$bulan = (int)$bulan;

// ARRAY NAMA BULAN
$bulan_nama = array('','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');

$sql = "SELECT * FROM keuangan_masjid WHERE MONTH(tanggal) = $bulan AND YEAR(tanggal) = $tahun ORDER BY tanggal DESC";
$result = $mysqli->query($sql);

// RINGKASAN
$sql_ringkas = "SELECT 
    SUM(CASE WHEN jenis = 'pemasukan' THEN jumlah ELSE 0 END) as masuk,
    SUM(CASE WHEN jenis = 'pengeluaran' THEN jumlah ELSE 0 END) as keluar
    FROM keuangan_masjid WHERE MONTH(tanggal) = $bulan AND YEAR(tanggal) = $tahun";
$ringkas = $mysqli->query($sql_ringkas)->fetch_assoc();
$total_masuk = $ringkas['masuk'] ? $ringkas['masuk'] : 0;
$total_keluar = $ringkas['keluar'] ? $ringkas['keluar'] : 0;
$saldo = $total_masuk - $total_keluar;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Keuangan Masjid</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../dist/css/style.css">
    <link rel="stylesheet" href="../dist/css/admin.css">
    <style>
        .stat-box { background: #f9f9f9; border-left: 4px solid #008000; padding: 15px; margin-bottom: 15px; border-radius: 4px; }
        .stat-label { color: #008000; font-weight: bold; font-size: 12px; }
        .stat-value { color: #333; font-size: 18px; font-weight: bold; }
        .form-container { background: white; border-radius: 8px; padding: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .form-group label { color: #008000; font-weight: bold; }
        .form-control:focus { border-color: #008000; box-shadow: 0 0 0 0.2rem rgba(0,128,0,0.25); }
        .btn-primary { background: #008000; border-color: #008000; }
        .btn-primary:hover { background: #004d00; border-color: #004d00; }
        .btn-danger { background: #e74c3c; border: none; padding: 5px 15px; border-radius: 4px; color: white; cursor: pointer; font-size: 12px; }
        .table-container { background: white; border-radius: 8px; padding: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<div class="container-fluid body">
	<div class="row">
		<div class="col-lg-2 sidebar">
			<?php include 'sidebar.php'; ?>
		</div>
		<div class="col-lg-10 main-content">
			<div class="panel panel-default">
				<div class="panel-body">
    <h2 style="color: #008000; margin-bottom: 20px;">💰 KELOLA KEUANGAN MASJID</h2>

    <!-- RINGKASAN -->
    <div class="row" style="margin-bottom: 30px;">
        <div class="col-md-4">
            <div class="stat-box">
                <div class="stat-label">📊 Total Pemasukan</div>
                <div class="stat-value" style="color: #27ae60;">Rp. <?php echo number_format($total_masuk, 0, ',', '.'); ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-box">
                <div class="stat-label">📉 Total Pengeluaran</div>
                <div class="stat-value" style="color: #e74c3c;">Rp. <?php echo number_format($total_keluar, 0, ',', '.'); ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-box">
                <div class="stat-label">💎 Saldo</div>
                <div class="stat-value" style="color: <?php echo ($saldo >= 0) ? '#27ae60' : '#e74c3c'; ?>;">Rp. <?php echo number_format($saldo, 0, ',', '.'); ?></div>
            </div>
        </div>
    </div>

    <!-- FORM TAMBAH -->
    <div class="form-container">
        <h4 style="color: #008000; margin-bottom: 20px;">➕ Catat Transaksi Baru</h4>
        
        <form method="POST">
            <input type="hidden" name="aksi" value="tambah">

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="form-group col-md-4">
                    <label>Jenis Transaksi</label>
                    <select name="jenis" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        <option value="pemasukan">Pemasukan</option>
                        <option value="pengeluaran">Pengeluaran</option>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>Kategori</label>
                    <input type="text" name="kategori" class="form-control" placeholder="Zakat, Infaq, Pemeliharaan, dll" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Sumber/Tujuan</label>
                    <input type="text" name="sumber_tujuan" class="form-control" placeholder="Nama pihak atau deskripsi" required>
                </div>
                <div class="form-group col-md-6">
                    <label>Jumlah (Rp)</label>
                    <input type="number" name="jumlah" class="form-control" placeholder="0" step="1000" required>
                </div>
            </div>

            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3" placeholder="Keterangan transaksi..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary">➕ CATAT</button>
        </form>
    </div>

    <!-- FILTER -->
    <div style="background: #f9f9f9; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
        <form method="GET" class="form-inline">
            <label style="margin-right: 15px; color: #008000; font-weight: bold;">Tampilkan:</label>
            <select name="bulan" class="form-control" style="width: 150px; margin-right: 10px;">
                <?php 
                for($i = 1; $i <= 12; $i++): 
                ?>
                    <option value="<?php echo $i; ?>" <?php echo ($i == $bulan) ? 'selected' : ''; ?>>
                        <?php echo $bulan_nama[$i]; ?>
                    </option>
                <?php endfor; ?>
            </select>

            <select name="tahun" class="form-control" style="width: 120px; margin-right: 10px;">
                <?php 
                for($i = date('Y'); $i >= date('Y')-5; $i--): 
                ?>
                    <option value="<?php echo $i; ?>" <?php echo ($i == $tahun) ? 'selected' : ''; ?>>
                        <?php echo $i; ?>
                    </option>
                <?php endfor; ?>
            </select>

            <button type="submit" class="btn btn-primary">🔍 Tampilkan</button>
        </form>
    </div>

    <!-- TABEL DATA -->
    <div class="table-container">
        <h4 style="color: #008000; margin-bottom: 20px;">📋 Transaksi <?php echo $bulan_nama[$bulan] . ' ' . $tahun; ?></h4>
        <div style="overflow-x: auto;">
            <table class="table table-striped" style="margin: 0;">
                <thead style="background: #008000; color: white;">
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Kategori</th>
                        <th>Sumber/Tujuan</th>
                        <th>Keterangan</th>
                        <th style="text-align: right;">Jumlah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if($result->num_rows > 0):
                        while($row = $result->fetch_assoc()): 
                            $warna = ($row['jenis'] == 'pemasukan') ? '#27ae60' : '#e74c3c';
                    ?>
                    <tr>
                        <td><strong><?php echo date('d-m-Y', strtotime($row['tanggal'])); ?></strong></td>
                        <td>
                            <span style="padding: 3px 10px; border-radius: 3px; font-size: 11px; background: <?php echo ($row['jenis'] == 'pemasukan') ? '#e8f5e9' : '#ffebee'; ?>; color: <?php echo $warna; ?>; font-weight: bold;">
                                <?php echo ($row['jenis'] == 'pemasukan') ? '➕ Masuk' : '➖ Keluar'; ?>
                            </span>
                        </td>
                        <td><?php echo $row['kategori']; ?></td>
                        <td><?php echo $row['sumber_tujuan']; ?></td>
                        <td><?php echo substr($row['keterangan'], 0, 30); ?></td>
                        <td style="text-align: right; color: <?php echo $warna; ?>; font-weight: bold;">
                            Rp. <?php echo number_format($row['jumlah'], 0, ',', '.'); ?>
                        </td>
                        <td>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus?');">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <button type="submit" class="btn-danger">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="7" style="text-align: center; color: #999; padding: 20px;">Belum ada transaksi untuk periode ini</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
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

<script src="../assets/jquery/jquery-2.1.4.min.js"></script>
<script src="../assets/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>

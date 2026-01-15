<?php
/**
 * ADMIN OPEN DONASI
 * File: admin/donasi-admin.php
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
        $nama_campaign = $mysqli->real_escape_string($_POST['nama_campaign']);
        $deskripsi = $mysqli->real_escape_string($_POST['deskripsi']);
        $kategori = $mysqli->real_escape_string($_POST['kategori']);
        $target_donasi = $_POST['target_donasi'];
        $metode_pembayaran = $mysqli->real_escape_string($_POST['metode_pembayaran']);
        $link_publikasi = $mysqli->real_escape_string($_POST['link_publikasi']);
        $penanggung_jawab = $mysqli->real_escape_string($_POST['penanggung_jawab']);
        $nomor_kontak = $mysqli->real_escape_string($_POST['nomor_kontak']);
        
        // Cek duplikat
        $check_sql = "SELECT id FROM open_donasi WHERE nama_campaign='$nama_campaign'";
        $check_result = $mysqli->query($check_sql);
        if($check_result->num_rows > 0){
            echo "<script>alert('Campaign dengan nama yang sama sudah ada!'); location.href='donasi-admin.php';</script>";
            exit;
        }
        
        $sql_insert = "INSERT INTO open_donasi (nama_campaign, deskripsi, kategori, target_donasi, metode_pembayaran, link_publikasi, penanggung_jawab, nomor_kontak, status) 
                       VALUES ('$nama_campaign', '$deskripsi', '$kategori', $target_donasi, '$metode_pembayaran', '$link_publikasi', '$penanggung_jawab', '$nomor_kontak', 'aktif')";
        
        if($mysqli->query($sql_insert)){
            echo "<script>alert('Campaign berhasil dibuat!'); location.href='donasi-admin.php';</script>";
            exit;
        }
    }
    elseif($aksi == 'edit'){
        $id = $_POST['id'];
        $nama_campaign = $mysqli->real_escape_string($_POST['nama_campaign']);
        $deskripsi = $mysqli->real_escape_string($_POST['deskripsi']);
        $kategori = $mysqli->real_escape_string($_POST['kategori']);
        $target_donasi = $_POST['target_donasi'];
        $metode_pembayaran = $mysqli->real_escape_string($_POST['metode_pembayaran']);
        $link_publikasi = $mysqli->real_escape_string($_POST['link_publikasi']);
        $penanggung_jawab = $mysqli->real_escape_string($_POST['penanggung_jawab']);
        $nomor_kontak = $mysqli->real_escape_string($_POST['nomor_kontak']);
        $status = $_POST['status'];
        
        $sql_update = "UPDATE open_donasi SET nama_campaign='$nama_campaign', deskripsi='$deskripsi', kategori='$kategori', target_donasi=$target_donasi, metode_pembayaran='$metode_pembayaran', link_publikasi='$link_publikasi', penanggung_jawab='$penanggung_jawab', nomor_kontak='$nomor_kontak', status='$status' WHERE id=$id";
        
        if($mysqli->query($sql_update)){
            echo "<script>alert('Data berhasil diupdate!'); location.href='donasi-admin.php';</script>";
            exit;
        }
    }
    elseif($aksi == 'hapus'){
        $id = $_POST['id'];
        if($mysqli->query("DELETE FROM open_donasi WHERE id=$id")){
            echo "<script>alert('Campaign berhasil dihapus!'); location.href='donasi-admin.php';</script>";
            exit;
        }
    }
    elseif($aksi == 'catat_donasi'){
        $campaign_id = $_POST['campaign_id'];
        $nama_donatur = $mysqli->real_escape_string($_POST['nama_donatur']);
        $email = $mysqli->real_escape_string($_POST['email']);
        $nomor_hp = $mysqli->real_escape_string($_POST['nomor_hp']);
        $jumlah_donasi = $_POST['jumlah_donasi'];
        $metode_bayar = $mysqli->real_escape_string($_POST['metode_bayar']);
        $tanggal_donasi = $_POST['tanggal_donasi'];
        $anonim = isset($_POST['anonim']) ? 1 : 0;
        $ucapan = $mysqli->real_escape_string($_POST['ucapan']);
        $status = isset($_POST['status']) ? $_POST['status'] : 'terverifikasi';
        
        $sql_donasi = "INSERT INTO donatur (campaign_id, nama_donatur, email, nomor_hp, jumlah_donasi, metode_bayar, tanggal_donasi, anonim, ucapan, status_terima) 
                       VALUES ($campaign_id, '$nama_donatur', '$email', '$nomor_hp', $jumlah_donasi, '$metode_bayar', '$tanggal_donasi', $anonim, '$ucapan', '$status')";
        
        if($mysqli->query($sql_donasi)){
            echo "<script>alert('Donasi berhasil dicatat!'); location.href='donasi-admin.php';</script>";
            exit;
        }
    }
    elseif($aksi == 'verifikasi_donasi'){
        $id = $_POST['id'];
        $status_baru = $_POST['status_baru'];
        
        $sql_verif = "UPDATE donatur SET status_terima='$status_baru' WHERE id=$id";
        if($mysqli->query($sql_verif)){
            $msg = ($status_baru == 'terverifikasi') ? 'Donasi berhasil diverifikasi!' : 'Donasi ditolak!';
            echo "<script>alert('$msg'); window.location.href='donasi-admin.php';</script>";
            exit;
        } else {
            echo "<script>alert('Error: " . $mysqli->error . "'); history.back();</script>";
            exit;
        }
    }
}

// GET DATA CAMPAIGN
$sql_campaign = "SELECT id, nama_campaign, target_donasi, status, created_at FROM open_donasi ORDER BY created_at DESC";
$result_campaign = $mysqli->query($sql_campaign);

// STATISTIK DONASI
$sql_stat = "SELECT 
    (SELECT COUNT(*) FROM open_donasi WHERE status = 'aktif') as campaign_aktif,
    (SELECT SUM(jumlah_donasi) FROM donatur WHERE status_terima = 'terverifikasi') as total_donasi,
    (SELECT COUNT(*) FROM donatur WHERE status_terima = 'pending') as pending_verifikasi";
$stat = $mysqli->query($sql_stat)->fetch_assoc();

$edit_mode = false;
$edit_data = null;
if(isset($_GET['edit'])){
    $edit_mode = true;
    $result_edit = $mysqli->query("SELECT * FROM open_donasi WHERE id=" . $_GET['edit']);
    $edit_data = $result_edit->fetch_assoc();
}

// GET DATA DONATUR PENDING
$sql_donatur = "SELECT * FROM donatur WHERE status_terima = 'pending' ORDER BY tanggal_dibuat DESC LIMIT 10";
$result_donatur = $mysqli->query($sql_donatur);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Open Donasi</title>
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
    <h2 style="color: #008000; margin-bottom: 20px;">💚 KELOLA OPEN DONASI</h2>

    <!-- STATISTIK -->
    <div class="row" style="margin-bottom: 30px;">
        <div class="col-md-4">
            <div class="stat-box">
                <div class="stat-label">📊 Campaign Aktif</div>
                <div class="stat-value"><?php echo $stat['campaign_aktif']; ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-box">
                <div class="stat-label">💰 Total Donasi</div>
                <div class="stat-value" style="color: #27ae60;">Rp. <?php echo number_format($stat['total_donasi'], 0, ',', '.'); ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-box">
                <div class="stat-label">⏳ Pending Verifikasi</div>
                <div class="stat-value" style="color: #ff9800;"><?php echo $stat['pending_verifikasi']; ?></div>
            </div>
        </div>
    </div>

    <?php if($edit_mode && $edit_data): ?>
        <div class="form-container" style="max-width: 800px;">
            <h4 style="color: #008000; margin-bottom: 20px;">✏️ Edit Campaign</h4>
            
            <form method="POST">
                <input type="hidden" name="aksi" value="edit">
                <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">

                <div class="form-group">
                    <label>Nama Campaign</label>
                    <input type="text" name="nama_campaign" class="form-control" value="<?php echo $edit_data['nama_campaign']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4" required><?php echo $edit_data['deskripsi']; ?></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Kategori</label>
                        <input type="text" name="kategori" class="form-control" value="<?php echo $edit_data['kategori']; ?>" placeholder="Pembangunan, Sosial, Pendidikan" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Target Donasi (Rp)</label>
                        <input type="number" name="target_donasi" class="form-control" value="<?php echo $edit_data['target_donasi']; ?>" step="100000" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="aktif" <?php echo ($edit_data['status'] == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                            <option value="selesai" <?php echo ($edit_data['status'] == 'selesai') ? 'selected' : ''; ?>>Selesai</option>
                            <option value="ditutup" <?php echo ($edit_data['status'] == 'ditutup') ? 'selected' : ''; ?>>Ditutup</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Metode Pembayaran (pisahkan dengan koma)</label>
                    <textarea name="metode_pembayaran" class="form-control" rows="2" placeholder="transfer bank, tunai, e-wallet" required><?php echo $edit_data['metode_pembayaran']; ?></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Penanggung Jawab</label>
                        <input type="text" name="penanggung_jawab" class="form-control" value="<?php echo $edit_data['penanggung_jawab']; ?>">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Nomor Kontak</label>
                        <input type="text" name="nomor_kontak" class="form-control" value="<?php echo $edit_data['nomor_kontak']; ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Link Publikasi (Opsional)</label>
                    <input type="url" name="link_publikasi" class="form-control" value="<?php echo $edit_data['link_publikasi']; ?>" placeholder="https://...">
                </div>

                <button type="submit" class="btn btn-primary">💾 SIMPAN</button>
                <a href="donasi-admin.php" class="btn btn-secondary">⬅️ BATAL</a>
            </form>
        </div>

    <?php else: ?>
        <div class="form-container">
            <h4 style="color: #008000; margin-bottom: 20px;">➕ Buat Campaign Donasi Baru</h4>
            
            <form method="POST">
                <input type="hidden" name="aksi" value="tambah">

                <div class="form-group">
                    <label>Nama Campaign</label>
                    <input type="text" name="nama_campaign" class="form-control" placeholder="Pembangunan Ruang Belajar" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4" placeholder="Deskripsi lengkap campaign..." required></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Kategori</label>
                        <input type="text" name="kategori" class="form-control" placeholder="Pembangunan, Sosial, Pendidikan" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Target Donasi (Rp)</label>
                        <input type="number" name="target_donasi" class="form-control" placeholder="0" step="100000" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Metode Pembayaran</label>
                        <input type="text" name="metode_pembayaran" class="form-control" placeholder="transfer bank, tunai, e-wallet" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Penanggung Jawab</label>
                        <input type="text" name="penanggung_jawab" class="form-control">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Nomor Kontak</label>
                        <input type="text" name="nomor_kontak" class="form-control" placeholder="08xxx...">
                    </div>
                </div>

                <div class="form-group">
                    <label>Link Publikasi (Opsional)</label>
                    <input type="url" name="link_publikasi" class="form-control" placeholder="https://...">
                </div>

                <button type="submit" class="btn btn-primary">➕ BUAT CAMPAIGN</button>
            </form>
        </div>

        <!-- FORM CATAT DONASI MASUK -->
        <div class="form-container" style="margin-top: 30px; background: #f0f8f0; border-left: 4px solid #008000;">
            <h4 style="color: #008000; margin-bottom: 20px;">💰 CATAT DONASI MASUK</h4>
            
            <form method="POST">
                <input type="hidden" name="aksi" value="catat_donasi">

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Campaign Donasi <span style="color: red;">*</span></label>
                        <select name="campaign_id" class="form-control" required>
                            <option value="">-- Pilih Campaign --</option>
                            <?php 
                            $campaigns = $mysqli->query("SELECT id, nama_campaign FROM open_donasi WHERE status='aktif' ORDER BY nama_campaign");
                            while($c = $campaigns->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $c['id']; ?>"><?php echo $c['nama_campaign']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Jumlah Donasi (Rp) <span style="color: red;">*</span></label>
                        <input type="number" name="jumlah_donasi" class="form-control" placeholder="Jumlah donasi" step="1000" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Nama Donatur</label>
                        <input type="text" name="nama_donatur" class="form-control" placeholder="Nama donatur">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" placeholder="email@example.com">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Nomor HP</label>
                        <input type="text" name="nomor_hp" class="form-control" placeholder="08xxxxxxxxx">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Tanggal Donasi</label>
                        <input type="date" name="tanggal_donasi" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Metode Pembayaran</label>
                        <input type="text" name="metode_bayar" class="form-control" placeholder="Transfer, Tunai, E-wallet" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Status Donasi</label>
                        <select name="status" class="form-control" required>
                            <option value="terverifikasi">✅ Terverifikasi (Langsung Dihitung)</option>
                            <option value="pending">⏳ Pending (Belum Diverifikasi)</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label style="display: block;">
                            <input type="checkbox" name="anonim"> ✓ Anonim
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label>Ucapan/Doa (Opsional)</label>
                    <textarea name="ucapan" class="form-control" rows="2" placeholder="Ucapan atau doa dari donatur..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary">💰 CATAT DONASI</button>
            </form>
        </div>

        <!-- TABEL CAMPAIGN -->
        <div class="table-container" style="margin-top: 30px;">
            <h4 style="color: #008000; margin-bottom: 20px;">📋 Daftar Campaign Donasi</h4>
            <div style="overflow-x: auto;">
                <table class="table table-striped" style="margin: 0;">
                    <thead style="background: #008000; color: white;">
                        <tr>
                            <th>Nama Campaign</th>
                            <th>Target</th>
                            <th>Terkumpul</th>
                            <th>Progress</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $result = $mysqli->query("SELECT c.id, c.nama_campaign, c.target_donasi, c.status, c.created_at, COALESCE(SUM(d.jumlah_donasi), 0) as terkumpul FROM open_donasi c LEFT JOIN donatur d ON c.id = d.campaign_id AND d.status_terima = 'terverifikasi' GROUP BY c.id ORDER BY c.created_at DESC");
                        while($row = $result->fetch_assoc()): 
                            $status_color = array('aktif' => '#008000', 'selesai' => '#27ae60', 'ditutup' => '#999');
                            $progress = $row['target_donasi'] > 0 ? round(($row['terkumpul'] / $row['target_donasi']) * 100, 1) : 0;
                            $progress = min($progress, 100);
                        ?>
                        <tr>
                            <td><strong><?php echo $row['nama_campaign']; ?></strong></td>
                            <td>Rp. <?php echo number_format($row['target_donasi'], 0, ',', '.'); ?></td>
                            <td style="color: #27ae60; font-weight: bold;">Rp. <?php echo number_format($row['terkumpul'], 0, ',', '.'); ?></td>
                            <td>
                                <div style="width: 100%; height: 20px; background: #f0f0f0; border-radius: 10px; overflow: hidden;">
                                    <div style="height: 100%; width: <?php echo $progress; ?>%; background: #008000;"></div>
                                </div>
                                <small><?php echo $progress; ?>%</small>
                            </td>
                            <td>
                                <span style="padding: 3px 10px; border-radius: 3px; background: <?php echo $status_color[$row['status']]; ?>; color: white; font-size: 11px; font-weight: bold;">
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="donasi-admin.php?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus?');">
                                    <input type="hidden" name="aksi" value="hapus">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" class="btn-danger">🗑️ Hapus</button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TABEL MANAGE DONASI -->
        <div class="table-container" style="margin-top: 30px;" id="manage-donasi">
            <h4 style="color: #008000; margin-bottom: 20px;">📊 MANAGE SEMUA DONASI</h4>
            
            <!-- TAB DONASI -->
            <ul class="nav nav-tabs" role="tablist" style="border-bottom: 2px solid #008000; margin-bottom: 20px;">
                <li role="presentation" class="active">
                    <a href="#donasi-pending" aria-controls="donasi-pending" role="tab" data-toggle="tab" style="color: #ff9800; font-weight: bold;">
                        ⏳ PENDING (<?php echo $mysqli->query("SELECT COUNT(*) as cnt FROM donatur WHERE status_terima='pending'")->fetch_assoc()['cnt']; ?>)
                    </a>
                </li>
                <li role="presentation">
                    <a href="#donasi-terverifikasi" aria-controls="donasi-terverifikasi" role="tab" data-toggle="tab" style="color: #27ae60; font-weight: bold;">
                        ✅ TERVERIFIKASI
                    </a>
                </li>
                <li role="presentation">
                    <a href="#donasi-ditolak" aria-controls="donasi-ditolak" role="tab" data-toggle="tab" style="color: #e74c3c; font-weight: bold;">
                        ❌ DITOLAK
                    </a>
                </li>
            </ul>

            <div class="tab-content">
                <!-- TAB PENDING -->
                <div role="tabpanel" class="tab-pane fade in active" id="donasi-pending">
                    <div style="overflow-x: auto;">
                        <table class="table table-striped" style="margin: 0;">
                            <thead style="background: #ff9800; color: white;">
                                <tr>
                                    <th>Nama Donatur</th>
                                    <th>Campaign</th>
                                    <th>Jumlah</th>
                                    <th>Metode</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $pending = $mysqli->query("SELECT * FROM donatur WHERE status_terima='pending' ORDER BY tanggal_dibuat DESC");
                                if($pending->num_rows > 0):
                                    while($d = $pending->fetch_assoc()): 
                                        $campaign = $mysqli->query("SELECT nama_campaign FROM open_donasi WHERE id=" . $d['campaign_id'])->fetch_assoc();
                                ?>
                                <tr>
                                    <td><strong><?php echo $d['anonim'] ? 'Anonim' : $d['nama_donatur']; ?></strong></td>
                                    <td><?php echo $campaign['nama_campaign'] ?? 'N/A'; ?></td>
                                    <td style="color: #ff9800; font-weight: bold;">Rp. <?php echo number_format($d['jumlah_donasi'], 0, ',', '.'); ?></td>
                                    <td><?php echo $d['metode_bayar']; ?></td>
                                    <td><?php echo date('d-m-Y', strtotime($d['tanggal_dibuat'])); ?></td>
                                    <td>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="aksi" value="verifikasi_donasi">
                                            <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                                            <input type="hidden" name="status_baru" value="terverifikasi">
                                            <button type="submit" class="btn btn-success btn-sm" style="padding: 3px 8px; font-size: 11px;">✅ Verifikasi</button>
                                        </form>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="aksi" value="verifikasi_donasi">
                                            <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                                            <input type="hidden" name="status_baru" value="ditolak">
                                            <button type="submit" class="btn btn-danger btn-sm" style="padding: 3px 8px; font-size: 11px;" onclick="return confirm('Yakin tolak donasi ini?');">❌ Tolak</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php 
                                    endwhile;
                                else:
                                ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; color: #999;">✅ Tidak ada donasi pending</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB TERVERIFIKASI -->
                <div role="tabpanel" class="tab-pane fade" id="donasi-terverifikasi">
                    <div style="overflow-x: auto;">
                        <table class="table table-striped" style="margin: 0;">
                            <thead style="background: #27ae60; color: white;">
                                <tr>
                                    <th>Nama Donatur</th>
                                    <th>Campaign</th>
                                    <th>Jumlah</th>
                                    <th>Metode</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $terverifikasi = $mysqli->query("SELECT * FROM donatur WHERE status_terima='terverifikasi' ORDER BY tanggal_dibuat DESC");
                                if($terverifikasi->num_rows > 0):
                                    while($d = $terverifikasi->fetch_assoc()): 
                                        $campaign = $mysqli->query("SELECT nama_campaign FROM open_donasi WHERE id=" . $d['campaign_id'])->fetch_assoc();
                                ?>
                                <tr>
                                    <td><strong><?php echo $d['anonim'] ? 'Anonim' : $d['nama_donatur']; ?></strong></td>
                                    <td><?php echo $campaign['nama_campaign'] ?? 'N/A'; ?></td>
                                    <td style="color: #27ae60; font-weight: bold;">Rp. <?php echo number_format($d['jumlah_donasi'], 0, ',', '.'); ?></td>
                                    <td><?php echo $d['metode_bayar']; ?></td>
                                    <td><?php echo date('d-m-Y', strtotime($d['tanggal_dibuat'])); ?></td>
                                </tr>
                                <?php 
                                    endwhile;
                                else:
                                ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; color: #999;">Belum ada donasi terverifikasi</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB DITOLAK -->
                <div role="tabpanel" class="tab-pane fade" id="donasi-ditolak">
                    <div style="overflow-x: auto;">
                        <table class="table table-striped" style="margin: 0;">
                            <thead style="background: #e74c3c; color: white;">
                                <tr>
                                    <th>Nama Donatur</th>
                                    <th>Campaign</th>
                                    <th>Jumlah</th>
                                    <th>Metode</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $ditolak = $mysqli->query("SELECT * FROM donatur WHERE status_terima='ditolak' ORDER BY tanggal_dibuat DESC");
                                if($ditolak->num_rows > 0):
                                    while($d = $ditolak->fetch_assoc()): 
                                        $campaign = $mysqli->query("SELECT nama_campaign FROM open_donasi WHERE id=" . $d['campaign_id'])->fetch_assoc();
                                ?>
                                <tr>
                                    <td><strong><?php echo $d['anonim'] ? 'Anonim' : $d['nama_donatur']; ?></strong></td>
                                    <td><?php echo $campaign['nama_campaign'] ?? 'N/A'; ?></td>
                                    <td style="color: #e74c3c; font-weight: bold;">Rp. <?php echo number_format($d['jumlah_donasi'], 0, ',', '.'); ?></td>
                                    <td><?php echo $d['metode_bayar']; ?></td>
                                    <td><?php echo date('d-m-Y', strtotime($d['tanggal_dibuat'])); ?></td>
                                </tr>
                                <?php 
                                    endwhile;
                                else:
                                ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; color: #999;">Belum ada donasi yang ditolak</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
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

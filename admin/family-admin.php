<?php
/**
 * ADMIN FAMILY CORNER
 * File: admin/family-admin.php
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
        $nama_kegiatan = $mysqli->real_escape_string($_POST['nama_kegiatan']);
        $deskripsi = $mysqli->real_escape_string($_POST['deskripsi']);
        $kategori = $_POST['kategori'];
        $tanggal_acara = $_POST['tanggal_acara'];
        $jam_mulai = $_POST['jam_mulai'];
        $jam_selesai = $_POST['jam_selesai'];
        $lokasi = $mysqli->real_escape_string($_POST['lokasi']);
        $kuota = $_POST['kuota'];
        $penanggung_jawab = $mysqli->real_escape_string($_POST['penanggung_jawab']);
        $nomor_telepon = $mysqli->real_escape_string($_POST['nomor_telepon']);
        
        // Cek duplikat
        $check_sql = "SELECT id FROM family_corner WHERE nama_kegiatan='$nama_kegiatan'";
        $check_result = $mysqli->query($check_sql);
        if($check_result->num_rows > 0){
            echo "<script>alert('Kegiatan dengan nama yang sama sudah ada!'); location.href='family-admin.php';</script>";
            exit;
        }
        
        $sql_insert = "INSERT INTO family_corner (nama_kegiatan, deskripsi, kategori, tanggal_acara, jam_mulai, jam_selesai, lokasi, kuota, penanggung_jawab, nomor_telepon, status) 
                       VALUES ('$nama_kegiatan', '$deskripsi', '$kategori', '$tanggal_acara', '$jam_mulai', '$jam_selesai', '$lokasi', $kuota, '$penanggung_jawab', '$nomor_telepon', 'akan_datang')";
        
        if($mysqli->query($sql_insert)){
            echo "<script>alert('Kegiatan berhasil ditambahkan!'); location.href='family-admin.php';</script>";
            exit;
        }
    }
    elseif($aksi == 'edit'){
        $id = $_POST['id'];
        $nama_kegiatan = $mysqli->real_escape_string($_POST['nama_kegiatan']);
        $deskripsi = $mysqli->real_escape_string($_POST['deskripsi']);
        $kategori = $_POST['kategori'];
        $tanggal_acara = $_POST['tanggal_acara'];
        $jam_mulai = $_POST['jam_mulai'];
        $jam_selesai = $_POST['jam_selesai'];
        $lokasi = $mysqli->real_escape_string($_POST['lokasi']);
        $kuota = $_POST['kuota'];
        $penanggung_jawab = $mysqli->real_escape_string($_POST['penanggung_jawab']);
        $nomor_telepon = $mysqli->real_escape_string($_POST['nomor_telepon']);
        $status = $_POST['status'];
        
        $sql_update = "UPDATE family_corner SET nama_kegiatan='$nama_kegiatan', deskripsi='$deskripsi', kategori='$kategori', tanggal_acara='$tanggal_acara', jam_mulai='$jam_mulai', jam_selesai='$jam_selesai', lokasi='$lokasi', kuota=$kuota, penanggung_jawab='$penanggung_jawab', nomor_telepon='$nomor_telepon', status='$status' WHERE id=$id";
        
        if($mysqli->query($sql_update)){
            echo "<script>alert('Data berhasil diupdate!'); location.href='family-admin.php';</script>";
            exit;
        }
    }
    elseif($aksi == 'hapus'){
        $id = $_POST['id'];
        if($mysqli->query("DELETE FROM family_corner WHERE id=$id")){
            echo "<script>alert('Kegiatan berhasil dihapus!'); location.href='family-admin.php';</script>";
            exit;
        }
    }
}

$sql = "SELECT * FROM family_corner ORDER BY tanggal_acara DESC";
$result = $mysqli->query($sql);

$edit_mode = false;
$edit_data = null;
if(isset($_GET['edit'])){
    $edit_mode = true;
    $result_edit = $mysqli->query("SELECT * FROM family_corner WHERE id=" . $_GET['edit']);
    $edit_data = $result_edit->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Family Corner</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../dist/css/style.css">
    <link rel="stylesheet" href="../dist/css/admin.css">
    <style>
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
    <h2 style="color: #008000; margin-bottom: 20px;">👨‍👩‍👧‍👦 KELOLA FAMILY CORNER</h2>

    <?php if($edit_mode && $edit_data): ?>
        <div class="form-container" style="max-width: 800px;">
            <h4 style="color: #008000; margin-bottom: 20px;">✏️ Edit Kegiatan</h4>
            
            <form method="POST">
                <input type="hidden" name="aksi" value="edit">
                <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">

                <div class="form-group">
                    <label>Nama Kegiatan</label>
                    <input type="text" name="nama_kegiatan" class="form-control" value="<?php echo $edit_data['nama_kegiatan']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4" required><?php echo $edit_data['deskripsi']; ?></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-3">
                        <label>Kategori</label>
                        <select name="kategori" class="form-control" required>
                            <option value="Pendidikan" <?php echo ($edit_data['kategori'] == 'Pendidikan') ? 'selected' : ''; ?>>Pendidikan</option>
                            <option value="Kesehatan" <?php echo ($edit_data['kategori'] == 'Kesehatan') ? 'selected' : ''; ?>>Kesehatan</option>
                            <option value="Pemberdayaan" <?php echo ($edit_data['kategori'] == 'Pemberdayaan') ? 'selected' : ''; ?>>Pemberdayaan</option>
                            <option value="Rekreasi" <?php echo ($edit_data['kategori'] == 'Rekreasi') ? 'selected' : ''; ?>>Rekreasi</option>
                            <option value="Lainnya" <?php echo ($edit_data['kategori'] == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                        </select>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Tanggal Acara</label>
                        <input type="date" name="tanggal_acara" class="form-control" value="<?php echo $edit_data['tanggal_acara']; ?>" required>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="form-control" value="<?php echo $edit_data['jam_mulai']; ?>" required>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Jam Selesai</label>
                        <input type="time" name="jam_selesai" class="form-control" value="<?php echo $edit_data['jam_selesai']; ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Lokasi</label>
                        <input type="text" name="lokasi" class="form-control" value="<?php echo $edit_data['lokasi']; ?>" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Kuota</label>
                        <input type="number" name="kuota" class="form-control" value="<?php echo $edit_data['kuota']; ?>" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="akan_datang" <?php echo ($edit_data['status'] == 'akan_datang') ? 'selected' : ''; ?>>Akan Datang</option>
                            <option value="sedang_berlangsung" <?php echo ($edit_data['status'] == 'sedang_berlangsung') ? 'selected' : ''; ?>>Sedang Berlangsung</option>
                            <option value="selesai" <?php echo ($edit_data['status'] == 'selesai') ? 'selected' : ''; ?>>Selesai</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Penanggung Jawab</label>
                        <input type="text" name="penanggung_jawab" class="form-control" value="<?php echo $edit_data['penanggung_jawab']; ?>">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Nomor Telepon</label>
                        <input type="text" name="nomor_telepon" class="form-control" value="<?php echo $edit_data['nomor_telepon']; ?>">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">💾 SIMPAN</button>
                <a href="family-admin.php" class="btn btn-secondary">⬅️ BATAL</a>
            </form>
        </div>

    <?php else: ?>
        <div class="form-container">
            <h4 style="color: #008000; margin-bottom: 20px;">➕ Tambah Kegiatan Baru</h4>
            
            <form method="POST">
                <input type="hidden" name="aksi" value="tambah">

                <div class="form-group">
                    <label>Nama Kegiatan</label>
                    <input type="text" name="nama_kegiatan" class="form-control" placeholder="Kelas Mengaji Anak" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4" placeholder="Deskripsi kegiatan..." required></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-3">
                        <label>Kategori</label>
                        <select name="kategori" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="Pendidikan">Pendidikan</option>
                            <option value="Kesehatan">Kesehatan</option>
                            <option value="Pemberdayaan">Pemberdayaan</option>
                            <option value="Rekreasi">Rekreasi</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Tanggal Acara</label>
                        <input type="date" name="tanggal_acara" class="form-control" required>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="form-control" required>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Jam Selesai</label>
                        <input type="time" name="jam_selesai" class="form-control" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Lokasi</label>
                        <input type="text" name="lokasi" class="form-control" placeholder="Ruang Belajar" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Kuota</label>
                        <input type="number" name="kuota" class="form-control" placeholder="30" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Biaya (Rp)</label>
                        <input type="number" name="biaya" class="form-control" placeholder="0" step="1000">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Penanggung Jawab</label>
                        <input type="text" name="penanggung_jawab" class="form-control">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Nomor Telepon</label>
                        <input type="text" name="nomor_telepon" class="form-control" placeholder="08xxx...">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">➕ TAMBAH</button>
            </form>
        </div>

        <div class="table-container" style="margin-top: 30px;">
            <h4 style="color: #008000; margin-bottom: 20px;">📋 Daftar Kegiatan</h4>
            <div style="overflow-x: auto;">
                <table class="table table-striped" style="margin: 0;">
                    <thead style="background: #008000; color: white;">
                        <tr>
                            <th>Nama Kegiatan</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Lokasi</th>
                            <th>Kuota</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $result = $mysqli->query("SELECT * FROM family_corner ORDER BY tanggal_acara DESC");
                        while($row = $result->fetch_assoc()): 
                            $status_color = array('akan_datang' => '#008000', 'sedang_berlangsung' => '#ff9800', 'selesai' => '#999');
                        ?>
                        <tr>
                            <td><strong><?php echo $row['nama_kegiatan']; ?></strong></td>
                            <td><?php echo $row['kategori']; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row['tanggal_acara'])); ?></td>
                            <td><?php echo $row['lokasi']; ?></td>
                            <td><?php echo $row['jumlah_peserta']; ?>/<?php echo $row['kuota']; ?></td>
                            <td>
                                <span style="padding: 3px 10px; border-radius: 3px; background: <?php echo $status_color[$row['status']]; ?>; color: white; font-size: 11px; font-weight: bold;">
                                    <?php echo ucfirst(str_replace('_', ' ', $row['status'])); ?>
                                </span>
                            </td>
                            <td>
                                <a href="family-admin.php?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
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

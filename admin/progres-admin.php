<?php
/**
 * ADMIN PROGRES PEMBANGUNAN
 * File: admin/progres-admin.php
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
        $nama_proyek = $mysqli->real_escape_string($_POST['nama_proyek']);
        $deskripsi = $mysqli->real_escape_string($_POST['deskripsi']);
        $tgl_mulai = $_POST['tgl_mulai'];
        $tgl_target_selesai = $_POST['tgl_target_selesai'];
        $persentase = $_POST['persentase'];
        $total_anggaran = $_POST['total_anggaran'];
        $realisasi_anggaran = $_POST['realisasi_anggaran'];
        $pic = $mysqli->real_escape_string($_POST['pic']);
        
        // HANDLE UPLOAD FOTO
        $foto = null;
        if(isset($_FILES['foto']) && $_FILES['foto']['size'] > 0){
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['foto']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if(in_array($ext, $allowed)){
                $new_filename = time() . '_' . uniqid() . '.' . $ext;
                $upload_path = '../images/progres/' . $new_filename;
                
                // Buat folder jika belum ada
                if(!is_dir('../images/progres/')){
                    mkdir('../images/progres/', 0777, true);
                }
                
                if(move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)){
                    $foto = 'images/progres/' . $new_filename;
                }
            }
        }
        
        // Cek duplikat
        $check_sql = "SELECT id FROM progres_pembangunan WHERE nama_proyek='$nama_proyek'";
        $check_result = $mysqli->query($check_sql);
        if($check_result->num_rows > 0){
            echo "<script>alert('Proyek dengan nama yang sama sudah ada!'); location.href='progres-admin.php';</script>";
            exit;
        }
        
        // INSERT dengan foto
        if($foto){
            $sql_insert = "INSERT INTO progres_pembangunan (nama_proyek, deskripsi, tgl_mulai, tgl_target_selesai, persentase, total_anggaran, realisasi_anggaran, pic, foto, status) 
                           VALUES ('$nama_proyek', '$deskripsi', '$tgl_mulai', '$tgl_target_selesai', $persentase, $total_anggaran, $realisasi_anggaran, '$pic', '$foto', 'dalam_proses')";
        } else {
            $sql_insert = "INSERT INTO progres_pembangunan (nama_proyek, deskripsi, tgl_mulai, tgl_target_selesai, persentase, total_anggaran, realisasi_anggaran, pic, status) 
                           VALUES ('$nama_proyek', '$deskripsi', '$tgl_mulai', '$tgl_target_selesai', $persentase, $total_anggaran, $realisasi_anggaran, '$pic', 'dalam_proses')";
        }
        
        if($mysqli->query($sql_insert)){
            echo "<script>alert('Proyek berhasil ditambahkan!'); location.href='progres-admin.php';</script>";
            exit;
        }
    }
    elseif($aksi == 'edit'){
        $id = $_POST['id'];
        $nama_proyek = $mysqli->real_escape_string($_POST['nama_proyek']);
        $deskripsi = $mysqli->real_escape_string($_POST['deskripsi']);
        $persentase = $_POST['persentase'];
        $realisasi_anggaran = $_POST['realisasi_anggaran'];
        $status = $_POST['status'];
        $tgl_selesai = $status == 'selesai' ? $_POST['tgl_selesai'] : 'NULL';
        
        // Get current data
        $current_data = $mysqli->query("SELECT foto FROM progres_pembangunan WHERE id=$id")->fetch_assoc();
        $foto = $current_data['foto'];
        
        // Handle foto delete checkbox
        if(isset($_POST['hapus_foto'])){
            if($foto && file_exists('../' . $foto)){
                unlink('../' . $foto);
            }
            $foto = null;
        }
        
        // Handle foto upload
        if(isset($_FILES['foto']) && $_FILES['foto']['size'] > 0){
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['foto']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if(in_array($ext, $allowed)){
                // Delete old foto if exists
                if($foto && file_exists('../' . $foto)){
                    unlink('../' . $foto);
                }
                
                $new_filename = time() . '_' . uniqid() . '.' . $ext;
                $upload_path = '../images/progres/' . $new_filename;
                
                // Create folder if not exists
                if(!is_dir('../images/progres/')){
                    mkdir('../images/progres/', 0777, true);
                }
                
                if(move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)){
                    $foto = 'images/progres/' . $new_filename;
                }
            }
        }
        
        // Update dengan foto
        if($foto){
            $sql_update = "UPDATE progres_pembangunan SET nama_proyek='$nama_proyek', deskripsi='$deskripsi', persentase=$persentase, realisasi_anggaran=$realisasi_anggaran, status='$status', tgl_selesai=$tgl_selesai, foto='$foto' WHERE id=$id";
        } else {
            $sql_update = "UPDATE progres_pembangunan SET nama_proyek='$nama_proyek', deskripsi='$deskripsi', persentase=$persentase, realisasi_anggaran=$realisasi_anggaran, status='$status', tgl_selesai=$tgl_selesai, foto=NULL WHERE id=$id";
        }
        
        if($mysqli->query($sql_update)){
            echo "<script>alert('Data berhasil diupdate!'); location.href='progres-admin.php';</script>";
            exit;
        }
    }
    elseif($aksi == 'hapus'){
        $id = $_POST['id'];
        
        // Get foto and delete it
        $get_foto = $mysqli->query("SELECT foto FROM progres_pembangunan WHERE id=$id")->fetch_assoc();
        if($get_foto['foto'] && file_exists('../' . $get_foto['foto'])){
            unlink('../' . $get_foto['foto']);
        }
        
        if($mysqli->query("DELETE FROM progres_pembangunan WHERE id=$id")){
            echo "<script>alert('Proyek berhasil dihapus!'); location.href='progres-admin.php';</script>";
            exit;
        }
    }
}

$sql = "SELECT * FROM progres_pembangunan ORDER BY created_at DESC";
$result = $mysqli->query($sql);

$edit_mode = false;
$edit_data = null;
if(isset($_GET['edit'])){
    $edit_mode = true;
    $result_edit = $mysqli->query("SELECT * FROM progres_pembangunan WHERE id=" . $_GET['edit']);
    $edit_data = $result_edit->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Progres Pembangunan</title>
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
    <h2 style="color: #008000; margin-bottom: 20px;">🏗️ KELOLA PROGRES PEMBANGUNAN</h2>

    <?php if($edit_mode && $edit_data): ?>
        <div class="form-container" style="max-width: 800px;">
            <h4 style="color: #008000; margin-bottom: 20px;">✏️ Edit Proyek</h4>
            
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="aksi" value="edit">
                <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">

                <div class="form-group">
                    <label>Nama Proyek</label>
                    <input type="text" name="nama_proyek" class="form-control" value="<?php echo $edit_data['nama_proyek']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4" required><?php echo $edit_data['deskripsi']; ?></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Persentase (%)</label>
                        <input type="number" name="persentase" class="form-control" value="<?php echo $edit_data['persentase']; ?>" min="0" max="100" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Realisasi Anggaran (Rp)</label>
                        <input type="number" name="realisasi_anggaran" class="form-control" value="<?php echo $edit_data['realisasi_anggaran']; ?>" step="100000">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="direncanakan" <?php echo ($edit_data['status'] == 'direncanakan') ? 'selected' : ''; ?>>Direncanakan</option>
                            <option value="dalam_proses" <?php echo ($edit_data['status'] == 'dalam_proses') ? 'selected' : ''; ?>>Dalam Proses</option>
                            <option value="selesai" <?php echo ($edit_data['status'] == 'selesai') ? 'selected' : ''; ?>>Selesai</option>
                        </select>
                    </div>
                </div>

                <div id="tgl_selesai_group" style="display: <?php echo ($edit_data['status'] == 'selesai') ? 'block' : 'none'; ?>;">
                    <div class="form-group">
                        <label>Tanggal Selesai</label>
                        <input type="date" name="tgl_selesai" class="form-control" value="<?php echo $edit_data['tgl_selesai']; ?>">
                    </div>
                </div>

                <?php if($edit_data['foto']): ?>
                <div class="form-group">
                    <label>Foto Saat Ini</label>
                    <div style="margin-bottom: 10px;">
                        <img src="../<?php echo $edit_data['foto']; ?>" alt="<?php echo $edit_data['nama_proyek']; ?>" style="max-width: 200px; border-radius: 4px;">
                    </div>
                    <label style="display: inline-block;">
                        <input type="checkbox" name="hapus_foto"> Hapus foto ini
                    </label>
                </div>
                <?php endif; ?>

                <div class="form-group">
                    <label>📷 Ganti Foto Proyek</label>
                    <input type="file" name="foto" class="form-control" accept="image/jpeg,image/jpg,image/png,image/gif">
                    <small class="form-text text-muted">Format: JPG, PNG, GIF (Max 5MB)</small>
                </div>

                <button type="submit" class="btn btn-primary">💾 SIMPAN</button>
                <a href="progres-admin.php" class="btn btn-secondary">⬅️ BATAL</a>
            </form>
        </div>

    <?php else: ?>
        <div class="form-container">
            <h4 style="color: #008000; margin-bottom: 20px;">➕ Tambah Proyek Baru</h4>
            
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="aksi" value="tambah">

                <div class="form-group">
                    <label>Nama Proyek</label>
                    <input type="text" name="nama_proyek" class="form-control" placeholder="Pembangunan Ruang Belajar" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4" placeholder="Deskripsi lengkap proyek..." required></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Tanggal Mulai</label>
                        <input type="date" name="tgl_mulai" class="form-control" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Target Selesai</label>
                        <input type="date" name="tgl_target_selesai" class="form-control" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Persentase (%)</label>
                        <input type="number" name="persentase" class="form-control" value="0" min="0" max="100" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Total Anggaran (Rp)</label>
                        <input type="number" name="total_anggaran" class="form-control" placeholder="0" step="100000" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Realisasi (Rp)</label>
                        <input type="number" name="realisasi_anggaran" class="form-control" placeholder="0" step="100000">
                    </div>
                </div>

                <div class="form-group">
                    <label>Penanggung Jawab</label>
                    <input type="text" name="pic" class="form-control" placeholder="Nama penanggung jawab">
                </div>

                <div class="form-group">
                    <label>📷 Foto Proyek</label>
                    <input type="file" name="foto" class="form-control" accept="image/jpeg,image/jpg,image/png,image/gif">
                    <small class="form-text text-muted">Format: JPG, PNG, GIF (Max 5MB)</small>
                </div>

                <button type="submit" class="btn btn-primary">➕ TAMBAH</button>
            </form>
        </div>

        <div class="table-container" style="margin-top: 30px;">
            <h4 style="color: #008000; margin-bottom: 20px;">📋 Daftar Proyek</h4>
            <div style="overflow-x: auto;">
                <table class="table table-striped" style="margin: 0;">
                    <thead style="background: #008000; color: white;">
                        <tr>
                            <th style="width: 80px;">Foto</th>
                            <th>Nama Proyek</th>
                            <th>Status</th>
                            <th>Progres</th>
                            <th>Anggaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $result = $mysqli->query("SELECT * FROM progres_pembangunan ORDER BY created_at DESC");
                        while($row = $result->fetch_assoc()): 
                            $status_color = array('direncanakan' => '#999', 'dalam_proses' => '#ff9800', 'selesai' => '#27ae60');
                        ?>
                        <tr>
                            <td>
                                <?php if($row['foto']): ?>
                                    <img src="../<?php echo $row['foto']; ?>" alt="<?php echo $row['nama_proyek']; ?>" style="width: 70px; height: 70px; object-fit: cover; border-radius: 4px;">
                                <?php else: ?>
                                    <span style="color: #999; font-size: 12px;">Tidak ada foto</span>
                                <?php endif; ?>
                            </td>
                            <td><strong><?php echo $row['nama_proyek']; ?></strong></td>
                            <td>
                                <span style="padding: 3px 10px; border-radius: 3px; background: <?php echo $status_color[$row['status']]; ?>; color: white; font-size: 11px; font-weight: bold;">
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                            </td>
                            <td>
                                <div style="width: 100%; height: 20px; background: #f0f0f0; border-radius: 10px; overflow: hidden;">
                                    <div style="height: 100%; width: <?php echo $row['persentase']; ?>%; background: #008000;"></div>
                                </div>
                                <?php echo $row['persentase']; ?>%
                            </td>
                            <td>
                                Rp. <?php echo number_format($row['total_anggaran'], 0, ',', '.'); ?>
                            </td>
                            <td>
                                <a href="progres-admin.php?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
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

<script>
document.querySelectorAll('[name="status"]').forEach(el => {
    el.addEventListener('change', function(){
        document.getElementById('tgl_selesai_group').style.display = (this.value == 'selesai') ? 'block' : 'none';
    });
});
</script>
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

<?php
/**
 * ADMIN DENAH MASJID
 * File: admin/denah-admin.php
 */

session_start();
require_once '../config/config.php';
require_once '../config/koneksi.php';

if(!isset($_SESSION['admin']) || $_SESSION['admin'] !== 1){
    header('Location: index.php');
    exit;
}

include 'header.php';

$sql = "SELECT * FROM denah_masjid ORDER BY urutan ASC";
$result = $mysqli->query($sql);

// PROSES FORM
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $aksi = $_POST['aksi'];
    
    if($aksi == 'tambah'){
        $nama_ruangan = $mysqli->real_escape_string($_POST['nama_ruangan']);
        $deskripsi = $mysqli->real_escape_string($_POST['deskripsi']);
        $luas = $_POST['luas'];
        $kapasitas = $_POST['kapasitas'];
        $urutan = $_POST['urutan'];
        
        // Cek duplikat
        $check_sql = "SELECT id FROM denah_masjid WHERE nama_ruangan='$nama_ruangan'";
        $check_result = $mysqli->query($check_sql);
        if($check_result->num_rows > 0){
            echo "<script>alert('Ruangan dengan nama yang sama sudah ada!'); location.href='denah-admin.php';</script>";
            exit;
        }
        
        $sql_insert = "INSERT INTO denah_masjid (nama_ruangan, deskripsi, luas, kapasitas, urutan, status) 
                       VALUES ('$nama_ruangan', '$deskripsi', $luas, $kapasitas, $urutan, 'aktif')";
        
        if($mysqli->query($sql_insert)){
            echo "<script>alert('Denah berhasil ditambahkan!'); location.href='denah-admin.php';</script>";
            exit;
        }
    }
    elseif($aksi == 'edit'){
        $id = $_POST['id'];
        $nama_ruangan = $mysqli->real_escape_string($_POST['nama_ruangan']);
        $deskripsi = $mysqli->real_escape_string($_POST['deskripsi']);
        $luas = $_POST['luas'];
        $kapasitas = $_POST['kapasitas'];
        $urutan = $_POST['urutan'];
        
        $sql_update = "UPDATE denah_masjid SET nama_ruangan='$nama_ruangan', deskripsi='$deskripsi', luas=$luas, kapasitas=$kapasitas, urutan=$urutan WHERE id=$id";
        
        if($mysqli->query($sql_update)){
            echo "<script>alert('Data berhasil diupdate!'); location.href='denah-admin.php';</script>";
            exit;
        }
    }
    elseif($aksi == 'hapus'){
        $id = $_POST['id'];
        $sql_delete = "DELETE FROM denah_masjid WHERE id=$id";
        if($mysqli->query($sql_delete)){
            echo "<script>alert('Denah berhasil dihapus!'); location.href='denah-admin.php';</script>";
            exit;
        }
    }
}

$edit_mode = false;
$edit_data = null;
if(isset($_GET['edit'])){
    $edit_mode = true;
    $edit_id = $_GET['edit'];
    $result_edit = $mysqli->query("SELECT * FROM denah_masjid WHERE id=$edit_id");
    $edit_data = $result_edit->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Denah Masjid</title>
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
    <h2 style="color: #008000; margin-bottom: 20px;">🏢 KELOLA DENAH MASJID</h2>

    <?php if($edit_mode && $edit_data): ?>
        <div class="form-container" style="max-width: 600px;">
            <h4 style="color: #008000; margin-bottom: 20px;">✏️ Edit Denah</h4>
            
            <form method="POST">
                <input type="hidden" name="aksi" value="edit">
                <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">

                <div class="form-group">
                    <label>Nama Ruangan</label>
                    <input type="text" name="nama_ruangan" class="form-control" value="<?php echo $edit_data['nama_ruangan']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4"><?php echo $edit_data['deskripsi']; ?></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Luas (m²)</label>
                        <input type="number" name="luas" class="form-control" value="<?php echo $edit_data['luas']; ?>" step="0.01" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Kapasitas</label>
                        <input type="number" name="kapasitas" class="form-control" value="<?php echo $edit_data['kapasitas']; ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Urutan Tampil</label>
                    <input type="number" name="urutan" class="form-control" value="<?php echo $edit_data['urutan']; ?>" min="0">
                </div>

                <button type="submit" class="btn btn-primary">💾 SIMPAN</button>
                <a href="denah-admin.php" class="btn btn-secondary">⬅️ BATAL</a>
            </form>
        </div>

    <?php else: ?>
        <div class="form-container">
            <h4 style="color: #008000; margin-bottom: 20px;">➕ Tambah Denah Baru</h4>
            
            <form method="POST">
                <input type="hidden" name="aksi" value="tambah">

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Nama Ruangan</label>
                        <input type="text" name="nama_ruangan" class="form-control" placeholder="Ruang Sholat Utama" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Urutan Tampil</label>
                        <input type="number" name="urutan" class="form-control" value="0" min="0">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Luas (m²)</label>
                        <input type="number" name="luas" class="form-control" placeholder="500" step="0.01" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Kapasitas</label>
                        <input type="number" name="kapasitas" class="form-control" placeholder="1000" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi ruangan..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary">➕ TAMBAH</button>
            </form>
        </div>

        <div class="table-container" style="margin-top: 30px;">
            <h4 style="color: #008000; margin-bottom: 20px;">📋 Daftar Denah</h4>
            <table class="table table-striped" style="margin: 0;">
                <thead style="background: #008000; color: white;">
                    <tr>
                        <th>Nama Ruangan</th>
                        <th>Luas (m²)</th>
                        <th>Kapasitas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $result = $mysqli->query("SELECT * FROM denah_masjid ORDER BY urutan ASC");
                    while($row = $result->fetch_assoc()): 
                    ?>
                    <tr>
                        <td><strong><?php echo $row['nama_ruangan']; ?></strong></td>
                        <td><?php echo $row['luas']; ?></td>
                        <td><?php echo $row['kapasitas']; ?> orang</td>
                        <td>
                            <a href="denah-admin.php?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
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

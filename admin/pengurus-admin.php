<?php
/**
 * ADMIN STRUKTUR PENGURUS
 * File: admin/pengurus-admin.php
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
        $jabatan = $mysqli->real_escape_string($_POST['jabatan']);
        $nama = $mysqli->real_escape_string($_POST['nama']);
        $nomor_hp = $mysqli->real_escape_string($_POST['nomor_hp']);
        $periode_awal = isset($_POST['periode_awal']) && $_POST['periode_awal'] ? $_POST['periode_awal'] : 0;
        $periode_akhir = isset($_POST['periode_akhir']) && $_POST['periode_akhir'] ? $_POST['periode_akhir'] : 0;
        $deskripsi = $mysqli->real_escape_string($_POST['deskripsi']);
        $urutan = isset($_POST['urutan']) ? $_POST['urutan'] : 0;
        
        // HANDLE UPLOAD FOTO
        $foto = null;
        if(isset($_FILES['foto']) && $_FILES['foto']['size'] > 0){
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['foto']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if(in_array($ext, $allowed)){
                $new_filename = time() . '_' . uniqid() . '.' . $ext;
                $upload_path = '../images/pengurus/' . $new_filename;
                
                if(move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)){
                    $foto = 'images/pengurus/' . $new_filename;
                }
            }
        }
        
        // CEK DUPLIKAT - Cegah insert data yang sama
        $check_sql = "SELECT id FROM struktur_pengurus WHERE nama='$nama' AND jabatan='$jabatan'";
        $check_result = $mysqli->query($check_sql);
        
        if($check_result->num_rows > 0){
            echo "<script>alert('Data pengurus dengan nama dan jabatan yang sama sudah ada!'); location.href='pengurus-admin.php';</script>";
            exit;
        }
        
        // SIMPAN KE DATABASE
        if($foto){
            $sql_insert = "INSERT INTO struktur_pengurus (jabatan, nama, nomor_hp, periode_awal, periode_akhir, deskripsi, urutan, status_aktif, foto) 
                           VALUES ('$jabatan', '$nama', '$nomor_hp', $periode_awal, $periode_akhir, '$deskripsi', $urutan, 1, '$foto')";
        } else {
            $sql_insert = "INSERT INTO struktur_pengurus (jabatan, nama, nomor_hp, periode_awal, periode_akhir, deskripsi, urutan, status_aktif) 
                           VALUES ('$jabatan', '$nama', '$nomor_hp', $periode_awal, $periode_akhir, '$deskripsi', $urutan, 1)";
        }
        
        if($mysqli->query($sql_insert)){
            echo "<script>alert('Pengurus berhasil ditambahkan!'); location.href='pengurus-admin.php';</script>";
        } else {
            echo "<script>alert('Error: " . $mysqli->error . "');</script>";
        }
    }
    elseif($aksi == 'edit'){
        $id = $_POST['id'];
        $jabatan = $mysqli->real_escape_string($_POST['jabatan']);
        $nama = $mysqli->real_escape_string($_POST['nama']);
        $nomor_hp = $mysqli->real_escape_string($_POST['nomor_hp']);
        $periode_awal = $_POST['periode_awal'];
        $periode_akhir = $_POST['periode_akhir'];
        $deskripsi = $mysqli->real_escape_string($_POST['deskripsi']);
        $urutan = $_POST['urutan'];
        
        // Get current foto
        $sql_get = "SELECT foto FROM struktur_pengurus WHERE id=$id";
        $result_get = $mysqli->query($sql_get);
        $current_row = $result_get->fetch_assoc();
        $foto = $current_row['foto'];
        
        // HANDLE UPLOAD FOTO BARU
        if(isset($_FILES['foto']) && $_FILES['foto']['size'] > 0){
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['foto']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if(in_array($ext, $allowed)){
                // Hapus foto lama
                if($foto && file_exists('../' . $foto)){
                    unlink('../' . $foto);
                }
                
                $new_filename = time() . '_' . uniqid() . '.' . $ext;
                $upload_path = '../images/pengurus/' . $new_filename;
                
                if(move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)){
                    $foto = 'images/pengurus/' . $new_filename;
                }
            }
        }
        
        // UPDATE KE DATABASE
        $sql_update = "UPDATE struktur_pengurus SET jabatan='$jabatan', nama='$nama', nomor_hp='$nomor_hp', periode_awal='$periode_awal', periode_akhir='$periode_akhir', deskripsi='$deskripsi', urutan=$urutan, foto='$foto' WHERE id=$id";
        
        if($mysqli->query($sql_update)){
            echo "<script>alert('Data berhasil diupdate!'); location.href='pengurus-admin.php';</script>";
        } else {
            echo "<script>alert('Error: " . $mysqli->error . "');</script>";
        }
    }
    elseif($aksi == 'hapus'){
        $id = $_POST['id'];
        
        // Get foto sebelum hapus
        $sql_get = "SELECT foto FROM struktur_pengurus WHERE id=$id";
        $result_get = $mysqli->query($sql_get);
        $row_get = $result_get->fetch_assoc();
        
        // Hapus file foto
        if($row_get['foto'] && file_exists('../' . $row_get['foto'])){
            unlink('../' . $row_get['foto']);
        }
        
        $sql_delete = "DELETE FROM struktur_pengurus WHERE id=$id";
        if($mysqli->query($sql_delete)){
            echo "<script>alert('Pengurus berhasil dihapus!'); location.href='pengurus-admin.php';</script>";
        }
    }
}

$edit_mode = false;
$edit_data = null;
if(isset($_GET['edit'])){
    $edit_mode = true;
    $edit_id = $_GET['edit'];
    $sql_edit = "SELECT * FROM struktur_pengurus WHERE id=$edit_id";
    $result_edit = $mysqli->query($sql_edit);
    $edit_data = $result_edit->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Struktur Pengurus</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../dist/css/style.css">
    <link rel="stylesheet" href="../dist/css/admin.css">
    <style>
        .form-container {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .form-group label {
            color: #008000;
            font-weight: bold;
        }
        .form-control {
            border-color: #ddd;
        }
        .form-control:focus {
            border-color: #008000;
            box-shadow: 0 0 0 0.2rem rgba(0,128,0,0.25);
        }
        .btn-primary {
            background: #008000;
            border-color: #008000;
        }
        .btn-primary:hover {
            background: #004d00;
            border-color: #004d00;
        }
        .btn-danger {
            background: #e74c3c;
            border: none;
            padding: 5px 15px;
            border-radius: 4px;
            color: white;
            cursor: pointer;
            font-size: 12px;
        }
        .table-container {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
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
    <h2 style="color: #008000; margin-bottom: 20px;">👥 KELOLA STRUKTUR PENGURUS</h2>

    <?php if($edit_mode && $edit_data): ?>
        <!-- FORM EDIT -->
        <div class="form-container" style="max-width: 600px;">
            <h4 style="color: #008000; margin-bottom: 20px;">✏️ Edit Pengurus</h4>
            
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="aksi" value="edit">
                <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">

                <div class="form-group">
                    <label>Jabatan</label>
                    <input type="text" name="jabatan" class="form-control" value="<?php echo $edit_data['jabatan']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="<?php echo $edit_data['nama']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Nomor HP</label>
                    <input type="text" name="nomor_hp" class="form-control" value="<?php echo $edit_data['nomor_hp']; ?>">
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Periode Awal</label>
                        <input type="number" name="periode_awal" class="form-control" value="<?php echo $edit_data['periode_awal']; ?>" min="2000" max="2099">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Periode Akhir</label>
                        <input type="number" name="periode_akhir" class="form-control" value="<?php echo $edit_data['periode_akhir']; ?>" min="2000" max="2099">
                    </div>
                </div>

                <div class="form-group">
                    <label>Urutan Tampil</label>
                    <input type="number" name="urutan" class="form-control" value="<?php echo $edit_data['urutan']; ?>" min="0">
                </div>

                <div class="form-group">
                    <label>Foto Profil</label>
                    <?php if($edit_data['foto']): ?>
                        <div style="margin-bottom: 10px;">
                            <img src="../<?php echo $edit_data['foto']; ?>" style="max-width: 150px; border-radius: 8px;">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                    <small style="color: #666; display: block; margin-top: 5px;">Format: JPG, PNG, GIF (Max 5MB)</small>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4"><?php echo $edit_data['deskripsi']; ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">💾 SIMPAN</button>
                <a href="pengurus-admin.php" class="btn btn-secondary">⬅️ BATAL</a>
            </form>
        </div>

    <?php else: ?>
        <!-- FORM TAMBAH -->
        <div class="form-container">
            <h4 style="color: #008000; margin-bottom: 20px;">➕ Tambah Pengurus Baru</h4>
            
            <form method="POST" enctype="multipart/form-data" style="max-width: 100%;">
                <input type="hidden" name="aksi" value="tambah">

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Jabatan</label>
                        <input type="text" name="jabatan" class="form-control" placeholder="Ketua, Wakil, Sekretaris, dll" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="Nama lengkap" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Nomor HP</label>
                        <input type="text" name="nomor_hp" class="form-control" placeholder="08xxx...">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Urutan Tampil</label>
                        <input type="number" name="urutan" class="form-control" value="0" min="0">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Periode Awal</label>
                        <input type="number" name="periode_awal" class="form-control" placeholder="2024" min="2000" max="2099">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Periode Akhir</label>
                        <input type="number" name="periode_akhir" class="form-control" placeholder="2027" min="2000" max="2099">
                    </div>
                </div>

                <div class="form-group">
                    <label>Foto Profil</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                    <small style="color: #666; display: block; margin-top: 5px;">Format: JPG, PNG, GIF (Max 5MB)</small>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi singkat (opsional)"></textarea>
                </div>

                <button type="submit" class="btn btn-primary">➕ TAMBAH</button>
            </form>
        </div>

        <!-- TABEL DATA -->
        <div class="table-container" style="margin-top: 30px;">
            <h4 style="color: #008000; margin-bottom: 20px;">📋 Daftar Pengurus</h4>
            <table class="table table-striped" style="margin: 0;">
                <thead style="background: #008000; color: white;">
                    <tr>
                        <th>Urutan</th>
                        <th>Jabatan</th>
                        <th>Nama</th>
                        <th>Nomor HP</th>
                        <th>Periode</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $result = $mysqli->query("SELECT * FROM struktur_pengurus ORDER BY urutan ASC");
                    while($row = $result->fetch_assoc()): 
                    ?>
                    <tr>
                        <td><strong><?php echo $row['urutan']; ?></strong></td>
                        <td><strong><?php echo $row['jabatan']; ?></strong></td>
                        <td><?php echo $row['nama']; ?></td>
                        <td><?php echo $row['nomor_hp']; ?></td>
                        <td><?php echo $row['periode_awal'] ? $row['periode_awal'] . ' - ' . $row['periode_akhir'] : '-'; ?></td>
                        <td>
                            <a href="pengurus-admin.php?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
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

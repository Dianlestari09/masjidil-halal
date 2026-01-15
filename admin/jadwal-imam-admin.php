<?php
/**
 * ADMIN JADWAL IMAM
 * File: admin/jadwal-imam-admin.php
 */

session_start();
require_once '../config/config.php';
require_once '../config/koneksi.php';

if(!isset($_SESSION['admin']) || $_SESSION['admin'] !== 1){
    header('Location: index.php');
    exit;
}

include 'header.php';

$sql = "SELECT * FROM jadwal_imam ORDER BY tanggal DESC, waktu DESC";
$result = $mysqli->query($sql);

// PROSES FORM
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $aksi = $_POST['aksi'];
    
    if($aksi == 'tambah'){
        $tanggal = $_POST['tanggal'];
        $waktu = $_POST['waktu'];
        $nama_imam = $mysqli->real_escape_string($_POST['nama_imam']);
        $nama_khutbah = $mysqli->real_escape_string($_POST['nama_khutbah']);
        $nama_bilal = $mysqli->real_escape_string($_POST['nama_bilal']);
        $nama_pengganti = $mysqli->real_escape_string($_POST['nama_pengganti']);
        $catatan = $mysqli->real_escape_string($_POST['catatan']);
        
        // Cek duplikat - cegah data yang sama diinsert berkali-kali
        $check_sql = "SELECT id FROM jadwal_imam WHERE tanggal='$tanggal' AND waktu='$waktu' AND nama_imam='$nama_imam'";
        $check_result = $mysqli->query($check_sql);
        
        if($check_result->num_rows > 0){
            echo "<script>alert('Data jadwal imam dengan tanggal, waktu, dan nama yang sama sudah ada!'); location.href='jadwal-imam-admin.php';</script>";
            exit;
        }
        
        $sql_insert = "INSERT INTO jadwal_imam (tanggal, waktu, nama_imam, nama_khutbah, nama_bilal, nama_pengganti, catatan) 
                       VALUES ('$tanggal', '$waktu', '$nama_imam', '$nama_khutbah', '$nama_bilal', '$nama_pengganti', '$catatan')";
        
        if($mysqli->query($sql_insert)){
            echo "<script>alert('Jadwal berhasil ditambahkan!'); location.href='jadwal-imam-admin.php';</script>";
            exit;
        }
    }
    elseif($aksi == 'edit'){
        $id = $_POST['id'];
        $tanggal = $_POST['tanggal'];
        $waktu = $_POST['waktu'];
        $nama_imam = $mysqli->real_escape_string($_POST['nama_imam']);
        $nama_khutbah = $mysqli->real_escape_string($_POST['nama_khutbah']);
        $nama_bilal = $mysqli->real_escape_string($_POST['nama_bilal']);
        $nama_pengganti = $mysqli->real_escape_string($_POST['nama_pengganti']);
        $catatan = $mysqli->real_escape_string($_POST['catatan']);
        
        $sql_update = "UPDATE jadwal_imam SET tanggal='$tanggal', waktu='$waktu', nama_imam='$nama_imam', nama_khutbah='$nama_khutbah', nama_bilal='$nama_bilal', nama_pengganti='$nama_pengganti', catatan='$catatan' WHERE id=$id";
        
        if($mysqli->query($sql_update)){
            echo "<script>alert('Data berhasil diupdate!'); location.href='jadwal-imam-admin.php';</script>";
            exit;
        }
    }
    elseif($aksi == 'hapus'){
        $id = $_POST['id'];
        if($mysqli->query("DELETE FROM jadwal_imam WHERE id=$id")){
            echo "<script>alert('Jadwal berhasil dihapus!'); location.href='jadwal-imam-admin.php';</script>";
            exit;
        }
    }
}

$edit_mode = false;
$edit_data = null;
if(isset($_GET['edit'])){
    $edit_mode = true;
    $result_edit = $mysqli->query("SELECT * FROM jadwal_imam WHERE id=" . $_GET['edit']);
    $edit_data = $result_edit->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Jadwal Imam</title>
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
    <h2 style="color: #008000; margin-bottom: 20px;">📅 KELOLA JADWAL IMAM & KHUTBAH</h2>

    <?php if($edit_mode && $edit_data): ?>
        <div class="form-container" style="max-width: 700px;">
            <h4 style="color: #008000; margin-bottom: 20px;">✏️ Edit Jadwal</h4>
            
            <form method="POST">
                <input type="hidden" name="aksi" value="edit">
                <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="<?php echo $edit_data['tanggal']; ?>" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Waktu Sholat</label>
                        <input type="time" name="waktu" class="form-control" value="<?php echo $edit_data['waktu']; ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Nama Imam</label>
                        <input type="text" name="nama_imam" class="form-control" value="<?php echo $edit_data['nama_imam']; ?>" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Nama Khutbah (Jumat)</label>
                        <input type="text" name="nama_khutbah" class="form-control" value="<?php echo $edit_data['nama_khutbah']; ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Nama Bilal</label>
                        <input type="text" name="nama_bilal" class="form-control" value="<?php echo $edit_data['nama_bilal']; ?>">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Nama Pengganti</label>
                        <input type="text" name="nama_pengganti" class="form-control" value="<?php echo $edit_data['nama_pengganti']; ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Catatan</label>
                    <textarea name="catatan" class="form-control" rows="3"><?php echo $edit_data['catatan']; ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">💾 SIMPAN</button>
                <a href="jadwal-imam-admin.php" class="btn btn-secondary">⬅️ BATAL</a>
            </form>
        </div>

    <?php else: ?>
        <div class="form-container">
            <h4 style="color: #008000; margin-bottom: 20px;">➕ Tambah Jadwal Baru</h4>
            
            <form method="POST">
                <input type="hidden" name="aksi" value="tambah">

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Waktu Sholat</label>
                        <input type="time" name="waktu" class="form-control" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Nama Imam</label>
                        <input type="text" name="nama_imam" class="form-control" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Nama Khutbah (Jumat)</label>
                        <input type="text" name="nama_khutbah" class="form-control">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Nama Bilal</label>
                        <input type="text" name="nama_bilal" class="form-control">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Nama Pengganti</label>
                        <input type="text" name="nama_pengganti" class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label>Catatan (Opsional)</label>
                    <textarea name="catatan" class="form-control" rows="3" placeholder="Catatan khusus..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary">➕ TAMBAH</button>
            </form>
        </div>

        <div class="table-container" style="margin-top: 30px;">
            <h4 style="color: #008000; margin-bottom: 20px;">📋 Daftar Jadwal</h4>
            <div style="overflow-x: auto;">
                <table class="table table-striped" style="margin: 0;">
                    <thead style="background: #008000; color: white;">
                        <tr>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Imam</th>
                            <th>Khutbah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $result = $mysqli->query("SELECT * FROM jadwal_imam ORDER BY tanggal DESC, waktu DESC LIMIT 30");
                        while($row = $result->fetch_assoc()): 
                        ?>
                        <tr>
                            <td><strong><?php echo date('d-m-Y', strtotime($row['tanggal'])); ?></strong></td>
                            <td><?php echo date('H:i', strtotime($row['waktu'])); ?></td>
                            <td><?php echo $row['nama_imam']; ?></td>
                            <td><?php echo $row['nama_khutbah'] ? $row['nama_khutbah'] : '-'; ?></td>
                            <td>
                                <a href="jadwal-imam-admin.php?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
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

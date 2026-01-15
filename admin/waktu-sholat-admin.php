<?php
/**
 * ADMIN WAKTU SHOLAT
 * File: admin/waktu-sholat-admin.php
 */

session_start();
require_once '../config/config.php';
require_once '../config/koneksi.php';
include 'header.php';

if(!isset($_SESSION['admin']) || $_SESSION['admin'] !== 1){
    header('Location: index.php');
    exit;
}

// GET DATA
$sql = "SELECT * FROM waktu_sholat ORDER BY FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')";
$result = $mysqli->query($sql) or die($mysqli->error);

// PROSES FORM
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $aksi = $_POST['aksi'];
    
    if($aksi == 'hapus'){
        $id = $_POST['id'];
        $sql_delete = "DELETE FROM waktu_sholat WHERE id=$id";
        if($mysqli->query($sql_delete)){
            echo "<script>alert('Data berhasil dihapus!'); location.href='waktu-sholat-admin.php';</script>";
        } else {
            echo "<script>alert('Error: " . $mysqli->error . "');</script>";
        }
    }
    elseif($aksi == 'edit'){
        $id = $_POST['id'];
        $subuh = $_POST['subuh'];
        $dzuhur = $_POST['dzuhur'];
        $ashar = $_POST['ashar'];
        $magrib = $_POST['magrib'];
        $isya = $_POST['isya'];
        
        $sql_update = "UPDATE waktu_sholat SET subuh='$subuh', dzuhur='$dzuhur', ashar='$ashar', magrib='$magrib', isya='$isya' WHERE id=$id";
        if($mysqli->query($sql_update)){
            echo "<script>alert('Data berhasil diupdate!'); location.href='waktu-sholat-admin.php';</script>";
        } else {
            echo "<script>alert('Error: " . $mysqli->error . "');</script>";
        }
    }
}

$edit_mode = false;
$edit_data = null;
if(isset($_GET['edit'])){
    $edit_mode = true;
    $edit_id = $_GET['edit'];
    $sql_edit = "SELECT * FROM waktu_sholat WHERE id=$edit_id";
    $result_edit = $mysqli->query($sql_edit);
    $edit_data = $result_edit->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Waktu Sholat</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../dist/css/style.css">
    <link rel="stylesheet" href="../dist/css/admin.css">
    <style>
        .table-container {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .time-input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .btn-edit {
            background: #008000;
            color: white;
            padding: 5px 15px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
        }
        .btn-edit:hover {
            background: #004d00;
            color: white;
            text-decoration: none;
        }
        .form-group label {
            color: #008000;
            font-weight: bold;
        }
        .btn-save {
            background: #008000;
            color: white;
            padding: 10px 30px;
            border-radius: 4px;
            border: none;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-save:hover {
            background: #004d00;
        }
        .btn-kembali {
            background: #666;
            color: white;
            padding: 10px 30px;
            border-radius: 4px;
            border: none;
            font-weight: bold;
            cursor: pointer;
            margin-left: 10px;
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
    <h2 style="color: #008000; margin-bottom: 20px;">🕐 KELOLA WAKTU SHOLAT</h2>

    <?php if($edit_mode && $edit_data): ?>
        <!-- FORM EDIT -->
        <div class="table-container" style="max-width: 600px;">
            <h4 style="color: #008000; margin-bottom: 20px;">✏️ Edit Waktu Sholat - <?php echo $edit_data['hari']; ?></h4>
            
            <form method="POST">
                <input type="hidden" name="aksi" value="edit">
                <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">

                <div class="form-group">
                    <label>Subuh</label>
                    <input type="time" name="subuh" class="time-input" value="<?php echo $edit_data['subuh']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Dzuhur</label>
                    <input type="time" name="dzuhur" class="time-input" value="<?php echo $edit_data['dzuhur']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Ashar</label>
                    <input type="time" name="ashar" class="time-input" value="<?php echo $edit_data['ashar']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Magrib</label>
                    <input type="time" name="magrib" class="time-input" value="<?php echo $edit_data['magrib']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Isya</label>
                    <input type="time" name="isya" class="time-input" value="<?php echo $edit_data['isya']; ?>" required>
                </div>

                <button type="submit" class="btn-save">💾 SIMPAN</button>
                <button type="button" onclick="location.href='waktu-sholat-admin.php'" class="btn-kembali">⬅️ BATAL</button>
            </form>
        </div>

    <?php else: ?>
        <!-- TABEL DATA -->
        <div class="table-container">
            <table class="table table-striped" style="margin: 0;">
                <thead style="background: #008000; color: white;">
                    <tr>
                        <th>Hari</th>
                        <th>Subuh</th>
                        <th>Dzuhur</th>
                        <th>Ashar</th>
                        <th>Magrib</th>
                        <th>Isya</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?php echo $row['hari']; ?></strong></td>
                        <td><?php echo $row['subuh']; ?></td>
                        <td><?php echo $row['dzuhur']; ?></td>
                        <td><?php echo $row['ashar']; ?></td>
                        <td><?php echo $row['magrib']; ?></td>
                        <td><?php echo $row['isya']; ?></td>
                        <td>
                            <a href="waktu-sholat-admin.php?edit=<?php echo $row['id']; ?>" class="btn-edit">✏️ Edit</a>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus data ini?');">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <button type="submit" class="btn-edit" style="background: #e74c3c; margin-left: 5px;">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <p style="margin-top: 20px; color: #666; font-size: 13px;">
            💡 <strong>Informasi:</strong> Edit waktu sholat sesuai dengan jadwal lokal Anda. Waktu sholat akan ditampilkan di halaman publik website.
        </p>
    <?php endif; ?>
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

<?php
require_once 'config/koneksi.php';

// Tambah kolom foto jika belum ada
$sql_alter = "ALTER TABLE struktur_pengurus ADD COLUMN foto VARCHAR(255) DEFAULT NULL";

if($mysqli->query($sql_alter)){
    echo "✅ Kolom 'foto' berhasil ditambahkan ke table struktur_pengurus";
} else {
    if(strpos($mysqli->error, "Duplicate column") !== false){
        echo "ℹ️ Kolom 'foto' sudah ada di table struktur_pengurus";
    } else {
        echo "❌ Error: " . $mysqli->error;
    }
}

$mysqli->close();
?>

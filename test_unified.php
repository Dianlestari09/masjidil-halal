<?php
require_once 'config/koneksi.php';

echo "✅ UNIFIED DATABASE TEST\n\n";
echo "Database: dbms_berita\n";

// Test article table
$result = $mysqli->query("SELECT COUNT(*) as total FROM article");
$row = $result->fetch_assoc();
echo "Articles: " . $row['total'] . "\n";

// Test waktu sholat
$result = $mysqli->query("SELECT COUNT(*) as total FROM waktu_sholat");
$row = $result->fetch_assoc();
echo "Waktu Sholat: " . $row['total'] . "\n";

// Test struktur pengurus
$result = $mysqli->query("SELECT COUNT(*) as total FROM struktur_pengurus");
$row = $result->fetch_assoc();
echo "Pengurus: " . $row['total'] . "\n";

// Test open donasi
$result = $mysqli->query("SELECT COUNT(*) as total FROM open_donasi");
$row = $result->fetch_assoc();
echo "Campaign Donasi: " . $row['total'] . "\n\n";

echo "✅ SEMUA TABEL BERHASIL DIAKSES\n";
echo "✅ DATABASE UNIFIED BERFUNGSI NORMAL\n";
?>

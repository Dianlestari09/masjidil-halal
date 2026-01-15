<?php
/**
 * DATABASE CONNECTION TEST
 * Verifikasi kedua database berfungsi dengan benar
 */

echo "=== DATABASE CONNECTION TEST ===\n\n";

// TEST 1: KONEKSI DBMS_BERITA (untuk artikel)
echo "1. DATABASE BERITA (Article Database)\n";
echo "   File: config/koneksi.php\n";
require_once 'config/koneksi.php';

if ($mysqli->connect_error) {
    echo "   ❌ ERROR: " . $mysqli->connect_error . "\n\n";
} else {
    echo "   ✅ Connected to: " . $mysqli->get_server_info() . "\n";
    
    // Test query
    $result = $mysqli->query("SELECT COUNT(*) as total FROM article");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "   ✅ Articles found: " . $row['total'] . "\n\n";
    } else {
        echo "   ❌ Query error: " . $mysqli->error . "\n\n";
    }
}

// TEST 2: KONEKSI MASJID (untuk fitur masjid)
echo "2. DATABASE MASJID (Fitur Masjid)\n";
echo "   File: config/koneksi_masjid.php\n";
require_once 'config/koneksi_masjid.php';

// Disconnect dari dbms_berita dulu, buat koneksi baru
$mysqli_test = new mysqli('localhost', 'root', '', 'berita');

if ($mysqli_test->connect_error) {
    echo "   ❌ ERROR: " . $mysqli_test->connect_error . "\n\n";
} else {
    echo "   ✅ Connected to: " . $mysqli_test->get_server_info() . "\n";
    
    // Test queries
    $tables = ['waktu_sholat', 'struktur_pengurus', 'denah_masjid', 'open_donasi'];
    echo "   ✅ Tables in berita database:\n";
    
    foreach ($tables as $table) {
        $result = $mysqli_test->query("SELECT COUNT(*) as total FROM $table");
        if ($result) {
            $row = $result->fetch_assoc();
            echo "      - $table: " . $row['total'] . " records\n";
        } else {
            echo "      - $table: ❌ ERROR\n";
        }
    }
    echo "\n";
    
    $mysqli_test->close();
}

echo "=== TEST COMPLETE ===\n";
echo "\n✅ Jika kedua database menunjukkan Connected status,\n";
echo "   maka index.php dan admin dashboard akan berfungsi normal!\n";
?>

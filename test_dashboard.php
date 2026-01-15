<?php
/**
 * TEST SCRIPT UNTUK VERIFIKASI DASHBOARD
 */

// Simulasikan session login untuk testing
session_start();
$_SESSION['username'] = 'admin_test';
$_SESSION['id'] = 1;

// Include koneksi
require_once 'config/config.php';
require_once 'config/koneksi_masjid.php';

// GET STATISTIK (sama seperti di dashboard)
$sql_waktu = "SELECT COUNT(*) as total FROM waktu_sholat";
$sql_pengurus = "SELECT COUNT(*) as total FROM struktur_pengurus WHERE status_aktif = 1";
$sql_denah = "SELECT COUNT(*) as total FROM denah_masjid";
$sql_jadwal = "SELECT COUNT(*) as total FROM jadwal_imam WHERE tanggal >= CURDATE()";
$sql_keuangan_masuk = "SELECT SUM(jumlah) as total FROM keuangan_masjid WHERE jenis = 'pemasukan' AND MONTH(tanggal) = MONTH(NOW())";
$sql_keuangan_keluar = "SELECT SUM(jumlah) as total FROM keuangan_masjid WHERE jenis = 'pengeluaran' AND MONTH(tanggal) = MONTH(NOW())";
$sql_kegiatan = "SELECT COUNT(*) as total FROM family_corner WHERE tanggal_acara >= CURDATE()";
$sql_donasi = "SELECT COUNT(*) as total FROM open_donasi WHERE status = 'aktif'";
$sql_donasi_terkumpul = "SELECT SUM(jumlah_donasi) as total FROM donatur WHERE status_terima = 'terverifikasi'";

echo "=== HASIL QUERY TEST ===\n\n";

echo "1. WAKTU SHOLAT:\n";
$result = $mysqli->query($sql_waktu);
if ($result) {
    $row = $result->fetch_assoc();
    echo "   Total: " . $row['total'] . "\n\n";
} else {
    echo "   ERROR: " . $mysqli->error . "\n\n";
}

echo "2. PENGURUS:\n";
$result = $mysqli->query($sql_pengurus);
if ($result) {
    $row = $result->fetch_assoc();
    echo "   Total (aktif): " . $row['total'] . "\n\n";
} else {
    echo "   ERROR: " . $mysqli->error . "\n\n";
}

echo "3. DENAH MASJID:\n";
$result = $mysqli->query($sql_denah);
if ($result) {
    $row = $result->fetch_assoc();
    echo "   Total: " . $row['total'] . "\n\n";
} else {
    echo "   ERROR: " . $mysqli->error . "\n\n";
}

echo "4. JADWAL IMAM (upcoming):\n";
$result = $mysqli->query($sql_jadwal);
if ($result) {
    $row = $result->fetch_assoc();
    echo "   Total: " . $row['total'] . "\n\n";
} else {
    echo "   ERROR: " . $mysqli->error . "\n\n";
}

echo "5. KEUANGAN MASUK (bulan ini):\n";
$result = $mysqli->query($sql_keuangan_masuk);
if ($result) {
    $row = $result->fetch_assoc();
    echo "   Total: Rp " . number_format($row['total'] ? $row['total'] : 0, 0, ',', '.') . "\n\n";
} else {
    echo "   ERROR: " . $mysqli->error . "\n\n";
}

echo "6. KEUANGAN KELUAR (bulan ini):\n";
$result = $mysqli->query($sql_keuangan_keluar);
if ($result) {
    $row = $result->fetch_assoc();
    echo "   Total: Rp " . number_format($row['total'] ? $row['total'] : 0, 0, ',', '.') . "\n\n";
} else {
    echo "   ERROR: " . $mysqli->error . "\n\n";
}

echo "7. KEGIATAN (akan datang):\n";
$result = $mysqli->query($sql_kegiatan);
if ($result) {
    $row = $result->fetch_assoc();
    echo "   Total: " . $row['total'] . "\n\n";
} else {
    echo "   ERROR: " . $mysqli->error . "\n\n";
}

echo "8. DONASI (campaign aktif):\n";
$result = $mysqli->query($sql_donasi);
if ($result) {
    $row = $result->fetch_assoc();
    echo "   Total: " . $row['total'] . "\n\n";
} else {
    echo "   ERROR: " . $mysqli->error . "\n\n";
}

echo "9. DONASI TERKUMPUL:\n";
$result = $mysqli->query($sql_donasi_terkumpul);
if ($result) {
    $row = $result->fetch_assoc();
    echo "   Total: Rp " . number_format($row['total'] ? $row['total'] : 0, 0, ',', '.') . "\n\n";
} else {
    echo "   ERROR: " . $mysqli->error . "\n\n";
}

echo "\n=== TEST SELESAI ===\n";
echo "✅ Jika semua query di atas menampilkan hasil tanpa ERROR, maka:\n";
echo "   Dashboard akan berfungsi normal!\n";
echo "\n📍 Akses di: http://localhost/berita/admin/masjid-dashboard.php\n";
echo "   (Pastikan sudah login sebagai admin terlebih dahulu)\n";
?>

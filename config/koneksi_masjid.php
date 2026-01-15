<?php
/**
 * KONEKSI DATABASE FITUR MASJID
 * Database: berita
 * Gunakan file ini untuk semua fitur masjid yang membutuhkan akses ke tabel tambahan
 */

$host = 'localhost';
$username = 'root';
$password = ''; // Sesuaikan jika ada password
$database = 'berita';

$mysqli_masjid = new mysqli($host, $username, $password, $database);

if ($mysqli_masjid->connect_error) {
    die("Connection failed: " . $mysqli_masjid->connect_error);
}

// Set charset to utf8mb4
$mysqli_masjid->set_charset("utf8mb4");

// Alias untuk kompatibilitas dengan code yang ada
$mysqli = $mysqli_masjid;
?>

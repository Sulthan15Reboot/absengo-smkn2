<?php
$host = 'localhost';
$db   = 'db_absensi_smkn2';
$user = 'root';           // ganti jika pakai user lain
$pass = '';               // ganti jika ada password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>
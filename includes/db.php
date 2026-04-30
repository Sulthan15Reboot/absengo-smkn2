<?php
$host = 'localhost';
$db   = 'db_absensi_smkn2'; // pastikan ini sesuai database kamu
$user = 'root';
$pass = '';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
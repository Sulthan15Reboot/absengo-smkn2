<?php
include 'includes/db.php';

$nis = $_POST['nis'];

// ambil nama dari tabel siswa
$q = mysqli_query($conn, "SELECT nama FROM siswa WHERE nis='$nis'");
$siswa = mysqli_fetch_assoc($q);

$nama = $siswa['nama'] ?? 'Tidak dikenal';

// cek biar tidak absen 2x sehari
$cek = mysqli_query($conn, "
    SELECT * FROM absensi 
    WHERE nis='$nis' AND DATE(waktu)=CURDATE()
");

if(mysqli_num_rows($cek) == 0){
    mysqli_query($conn, "
        INSERT INTO absensi (nis,nama) 
        VALUES ('$nis','$nama')
    ");
    echo "success";
} else {
    echo "sudah";
}
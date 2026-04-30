<?php
include 'includes/db.php';

$status = "";

if(isset($_POST['absen'])){
    $nis = $_POST['nis'];

    // cek siswa
    $q = mysqli_query($conn, "SELECT nama FROM siswa WHERE nis='$nis'");
    $siswa = mysqli_fetch_assoc($q);

    if($siswa){
        $nama = $siswa['nama'];

        // cek sudah absen atau belum hari ini
        $cek = mysqli_query($conn, "
            SELECT * FROM absensi 
            WHERE nis='$nis' AND DATE(waktu)=CURDATE()
        ");

        if(mysqli_num_rows($cek) == 0){
            mysqli_query($conn, "
                INSERT INTO absensi (nis,nama) 
                VALUES ('$nis','$nama')
            ");
            $status = "✅ Absen berhasil!";
        } else {
            $status = "⚠️ Sudah absen hari ini!";
        }
    } else {
        $status = "❌ NIS tidak ditemukan!";
    }
}

?>
<?php include 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi SMKN 2 Padang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js"></script>
</head>
<body>
    <div class="container">
        
        <!-- Header -->
        <div class="header">
            <h1>Absen Go SmkN 2 Padang</h1>
            <div class="date-time" id="date"></div>
            <div class="time" id="time"></div>
        </div>

        <!-- Camera Area -->
        <div class="camera-area">
            <video id="video" autoplay playsinline></video>
            <canvas id="canvas"></canvas>
        </div>

        <!-- Manual Input -->
         <form method="POST">
            <input type="text" name="nis" placeholder="Masukkan NIS (10 digit)" maxlength="10" required>
            <button type="submit" name="absen" class="btn-manual">
                <i class="fas fa-hand-pointer"></i> Absen Manual
            </button>
        </form>
        <div id="status">Arahkan kamera ke QR Code siswa atau masukkan NIS</div>

        <!-- Result -->
        <div id="result"></div>

        <!-- History -->
        <div class="history-section">
            <h2><i class="fas fa-history"></i> Riwayat Absensi Hari Ini</h2>
            <div id="historyList">
                <!-- Diisi oleh JavaScript -->
            </div>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
</body>
</html>
<?php
require_once 'includes/db.php';

$status = "";
$hasil = null;

if(isset($_POST['absen'])){
    $nis = trim($_POST['nis']);

    if(strlen($nis) != 10 || !is_numeric($nis)){
        $status = "❌ NIS harus 10 digit angka!";
    } else {

        $q = mysqli_query($conn, "SELECT nama, kelas FROM siswa WHERE nis='$nis'");
        $siswa = mysqli_fetch_assoc($q);

        if($siswa){
            $nama = $siswa['nama'];
            $kelas = $siswa['kelas'];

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

                $hasil = [
                    "nama" => $nama,
                    "kelas" => $kelas,
                    "status" => "Hadir",
                    "waktu" => date('H:i:s')
                ];

            } else {
                $status = "⚠️ Sudah absen hari ini!";
            }

        } else {
            $status = "❌ NIS tidak ditemukan!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Absensi SMKN 2 Padang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- QR tetap dipertahankan -->
    <script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js"></script>
</head>

<body>
<div class="container">

    <!-- HEADER -->
    <div class="header text-center">
        <h1>Absen Go SMKN 2 Padang</h1>
        <div id="date"></div>
        <div id="time"></div>
    </div>

    <!-- CAMERA -->
    <div class="camera-area text-center">
        <video id="video" autoplay playsinline></video>
        <canvas id="canvas"></canvas>
    </div>

    <!-- FORM ABSEN -->
    <form method="POST" class="manual-input text-center">
        <input type="text" name="nis" placeholder="Masukkan NIS (10 digit)" maxlength="10" required>
        <br><br>
        <button type="submit" name="absen" class="btn btn-primary">
            <i class="fas fa-hand-pointer"></i> Absen Manual
        </button>
    </form>

    <!-- STATUS -->
    <div id="status" class="text-center mt-3">
        <?php echo $status ?: "Arahkan kamera ke QR Code siswa atau masukkan NIS"; ?>
    </div>

    <!-- RESULT QR -->
    <div id="result"></div>

    <!-- RIWAYAT -->
    <div class="history-section mt-4">
        <h2><i class="fas fa-history"></i> Riwayat Absensi Hari Ini</h2>

        <div id="historyList">
        <?php
        $today = date('Y-m-d');

        $query = mysqli_query($conn, "
            SELECT * FROM absensi 
            WHERE DATE(waktu) = '$today'
            ORDER BY waktu DESC
        ");

        if(mysqli_num_rows($query) > 0){
            while($row = mysqli_fetch_assoc($query)){
                echo "
                <div class='history-item'>
                    <b>{$row['nama']}</b><br>
                    NIS: {$row['nis']}<br>
                    Jam: ".date('H:i:s', strtotime($row['waktu']))."
                </div>
                ";
            }
        } else {
            echo "<p>Belum ada absensi hari ini</p>";
        }
        ?>
        </div>
    </div>

</div>

<!-- JS (biar fitur lama tetap hidup) -->
<script src="assets/js/app.php"></script>

</body>
</html>
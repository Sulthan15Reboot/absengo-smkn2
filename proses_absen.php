<?php
include 'includes/db.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($action === 'history') {
    $today = date('Y-m-d');
    $stmt = $pdo->prepare("SELECT nama, kelas, status, TIME(waktu) as waktu 
                           FROM absensi 
                           WHERE tanggal = ? 
                           ORDER BY timestamp DESC LIMIT 10");
    $stmt->execute([$today]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// Proses Absen (QR atau Manual)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis = trim($_POST['nis'] ?? '');

    if (strlen($nis) !== 10 || !ctype_digit($nis)) {
        echo json_encode(['success' => false, 'message' => 'NIS harus 10 digit']);
        exit;
    }

    // Cek siswa
    $stmt = $pdo->prepare("SELECT nama, kelas FROM siswa WHERE nis = ?");
    $stmt->execute([$nis]);
    $siswa = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$siswa) {
        echo json_encode(['success' => false, 'message' => 'NIS tidak ditemukan!']);
        exit;
    }

    $now = new DateTime();
    $jam = (int)$now->format('H');
    $tanggal = $now->format('Y-m-d');
    $waktu = $now->format('H:i:s');

    // Tentukan status otomatis (bisa kamu sesuaikan)
    $status = 'HADIR';
    if ($jam >= 8 && $jam < 9) $status = 'TERLAMBAT';
    else if ($jam >= 9) $status = 'ALFA';   // atau sesuaikan aturan sekolah

    // Cek apakah sudah absen hari ini
    $cek = $pdo->prepare("SELECT id FROM absensi WHERE nis = ? AND tanggal = ?");
    $cek->execute([$nis, $tanggal]);
    if ($cek->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Siswa sudah absen hari ini!']);
        exit;
    }

    // Simpan absensi
    $stmt = $pdo->prepare("INSERT INTO absensi (nis, nama, kelas, status, tanggal, waktu) 
                           VALUES (?, ?, ?, ?, ?, ?)");
    $success = $stmt->execute([$nis, $siswa['nama'], $siswa['kelas'], $status, $tanggal, $waktu]);

    if ($success) {
        echo json_encode([
            'success' => true,
            'record' => [
                'nama' => $siswa['nama'],
                'kelas' => $siswa['kelas'],
                'status' => $status,
                'waktu' => $waktu
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan absensi']);
    }
    $jam = (int)$now->format('H');
    $menit = (int)$now->format('i');
        if ($jam < 7 || ($jam == 7 && $menit < 30)) {
        $status = 'HADIR';           
        } elseif ($jam < 8 || ($jam == 8 && $menit <= 15)) {
       $status = 'TERLAMBAT';       
       } else {
      $status = 'ALFA';                
      }
}
?>
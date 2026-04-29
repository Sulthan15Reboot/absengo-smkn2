<?php
include 'includes/db.php';

$today = date('Y-m-d');

$query = mysqli_query($conn, "
    SELECT * FROM absensi 
    WHERE DATE(waktu) = '$today'
    ORDER BY waktu DESC
");

$data = [];

while($row = mysqli_fetch_assoc($query)){
    $data[] = [
        "nama" => $row['nama'],
        "nis" => $row['nis'],
        "jam" => date('H:i:s', strtotime($row['waktu']))
    ];
}

echo json_encode($data);
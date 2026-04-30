<form method="POST">
    <input type="text" name="nis" placeholder="Masukkan NIS" maxlength="10" required>
    <button type="submit" name="absen">Absen</button>
</form>
<div id="status">
    <?php echo $status ?: "Masukkan NIS untuk absen"; ?>
</div>
<?php if($hasil): ?>
<div style="color: #28a745; text-align: center;">
    <h3><?php echo $hasil['nama']; ?></h3>
    <div><?php echo $hasil['kelas']; ?></div>
    <div><strong><?php echo $hasil['status']; ?></strong></div>
    <div><?php echo $hasil['waktu']; ?></div>
</div>
<?php endif; ?>
<div id="historyList">
<?php
$today = date('Y-m-d');

$query = mysqli_query($conn, "
    SELECT * FROM absensi 
    WHERE DATE(waktu)= '$today'
    ORDER BY waktu DESC
");

if(mysqli_num_rows($query) > 0){
    while($row = mysqli_fetch_assoc($query)){
        echo "
        <div class='history-item'>
            <div>
                <strong>{$row['nama']}</strong><br>
                <small>{$row['nis']}</small>
            </div>
            <div style='text-align:right;'>
                <strong>Hadir</strong><br>
                <small>".date('H:i:s', strtotime($row['waktu']))."</small>
            </div>
        </div>
        ";
    }
} else {
    echo "<div>Belum ada absensi hari ini</div>";
}
?>
</div>
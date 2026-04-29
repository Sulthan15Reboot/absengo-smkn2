// ABSEN MANUAL
function manualAbsen(){
    let nis = document.getElementById("nisInput").value;

    if(nis.length < 5){
        alert("NIS tidak valid");
        return;
    }

    fetch('absen.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'nis=' + nis
    })
    .then(res => res.text())
    .then(res => {
        if(res === "success"){
            document.getElementById("status").innerHTML = "✅ Absen berhasil!";
        } else {
            document.getElementById("status").innerHTML = "⚠️ Sudah absen hari ini!";
        }

        loadHistory(); // refresh riwayat
    });

function loadHistory(){
    fetch('history.php')
    .then(res => res.json())
    .then(data => {
        let html = "";

        if(data.length === 0){
            html = "<p>Belum ada absensi hari ini</p>";
        } else {
            data.forEach(item => {
                html += `
                <div class="history-item">
                    <b>${item.nama}</b><br>
                    NIS: ${item.nis}<br>
                    Jam: ${item.jam}
                </div>
                `;
            });
        }

        document.getElementById("historyList").innerHTML = html;
    });
}
window.onload = function(){
    loadHistory();
};
}
// ABSEN MANUAL
function manualAbsen(){
    let nis = document.getElementById("nisInput").value.trim();

    if(nis.length !== 10){
        alert("NIS harus 10 digit!");
        return;
    }

    fetch('absen.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'nis=' + encodeURIComponent(nis)
    })
    .then(res => res.text())
    .then(res => {
        if(res === "success"){
            document.getElementById("status").innerHTML = "✅ Absen berhasil!";
        } else if(res === "sudah"){
            document.getElementById("status").innerHTML = "⚠️ Sudah absen hari ini!";
        } else {
            document.getElementById("status").innerHTML = "❌ NIS tidak ditemukan!";
        }

        loadHistory(); // refresh riwayat
        document.getElementById("nisInput").value = ""; // reset input
    })
    .catch(err => {
        console.error(err);
        document.getElementById("status").innerHTML = "❌ Terjadi error!";
    });
}


// LOAD RIWAYAT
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
    })
    .catch(err => {
        console.error(err);
    });
}


// LOAD SAAT HALAMAN DIBUKA
window.onload = function(){
    loadHistory();
};
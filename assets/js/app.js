class AbsensiSMKN2 {
    constructor() {
        this.video = document.getElementById('video');
        this.canvas = document.getElementById('canvas');
        this.ctx = this.canvas.getContext('2d');
        this.nisInput = document.getElementById('nisInput');
        this.status = document.getElementById('status');
        this.result = document.getElementById('result');
        this.historyList = document.getElementById('historyList');

        this.init();
        this.updateDateTime();
        this.loadHistory();
    }

    init() {
        this.startCamera();
        this.nisInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') this.manualAbsen();
        });
    }

    updateDateTime() {
        const now = new Date();
        document.getElementById('date').textContent = now.toLocaleDateString('id-ID', {
            weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
        });
        document.getElementById('time').textContent = now.toLocaleTimeString('id-ID', {
            hour: '2-digit', minute: '2-digit', second: '2-digit'
        });
        setTimeout(() => this.updateDateTime(), 1000);
    }

    async startCamera() {
        try {
            const stream = await navigator.mediaDevices.getUserMedia({ 
                video: { facingMode: 'environment' } 
            });
            this.video.srcObject = stream;
            this.video.play();
            requestAnimationFrame(this.scan.bind(this));
        } catch (err) {
            console.error(err);
            this.status.textContent = 'Kamera tidak tersedia. Gunakan input manual.';
        }
    }

    scan() {
        if (this.video.readyState === this.video.HAVE_ENOUGH_DATA) {
            this.canvas.height = this.video.videoHeight;
            this.canvas.width = this.video.videoWidth;
            this.ctx.drawImage(this.video, 0, 0, this.canvas.width, this.canvas.height);

            const imageData = this.ctx.getImageData(0, 0, this.canvas.width, this.canvas.height);
            const code = jsQR(imageData.data, imageData.width, imageData.height);

            if (code) {
                const nis = code.data.replace(/[^0-9]/g, '');
                if (nis.length === 10) {
                    this.prosesAbsen(nis);
                    return;
                }
            }
        }
        requestAnimationFrame(this.scan.bind(this));
    }

    async prosesAbsen(nis) {
        this.status.textContent = 'Memproses absensi...';

        try {
            const response = await fetch('proses_absen.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `nis=${encodeURIComponent(nis)}`
            });

            const data = await response.json();

            if (data.success) {
                this.tampilkanHasil(data.record);
                this.loadHistory();
            } else {
                this.tampilkanError(data.message || 'Gagal memproses absensi');
            }
        } catch (err) {
            this.tampilkanError('Terjadi kesalahan koneksi');
        }
    }

    async manualAbsen() {
        const nis = this.nisInput.value.trim();
        if (nis.length === 10) {
            await this.prosesAbsen(nis);
        } else {
            this.tampilkanError('NIS harus 10 digit angka!');
        }
    }

    tampilkanHasil(record) {
        this.result.innerHTML = `
            <div style="color: #28a745; text-align: center;">
                <i class="fas fa-check-circle" style="font-size: 3em;"></i>
                <div style="font-size: 1.4em; margin: 10px 0;">${record.nama}</div>
                <div>${record.kelas}</div>
                <div style="font-size: 1.5em; font-weight: bold; margin-top: 10px;">${record.status}</div>
                <div style="font-size: 0.9em; margin-top: 10px;">${new Date(record.waktu).toLocaleTimeString('id-ID')}</div>
            </div>
        `;
        this.result.style.display = 'block';
        this.nisInput.value = '';

        setTimeout(() => {
            this.result.style.display = 'none';
            this.status.textContent = 'Arahkan kamera ke QR Code siswa...';
        }, 5000);
    }

    tampilkanError(pesan) {
        this.result.innerHTML = `<div style="color: #dc3545; text-align: center;">${pesan}</div>`;
        this.result.style.display = 'block';
        setTimeout(() => {
            this.result.style.display = 'none';
            this.status.textContent = 'Arahkan kamera ke QR Code siswa...';
        }, 4000);
    }

    async loadHistory() {
        try {
            const res = await fetch('proses_absen.php?action=history');
            const data = await res.json();

            let html = '';
            if (data.length === 0) {
                html = '<div style="text-align:center; color:#666; padding:20px;">Belum ada absensi hari ini</div>';
            } else {
                html = data.map(r => `
                    <div class="history-item ${r.status.toLowerCase()}">
                        <div>
                            <strong>${r.nama}</strong><br>
                            <small>${r.kelas}</small>
                        </div>
                        <div style="text-align:right;">
                            <div><strong>${r.status}</strong></div>
                            <small>${r.waktu}</small>
                        </div>
                    </div>
                `).join('');
            }
            this.historyList.innerHTML = html;
        } catch(e) {
            this.historyList.innerHTML = '<div style="color:red;">Gagal memuat riwayat</div>';
        }
    }
}

const app = new AbsensiSMKN2();
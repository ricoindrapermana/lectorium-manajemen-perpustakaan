<div class="footer">
            Lectorium - Manajemen Perpustakaan | Tugas Pengembangan Portofolio
        </div>
    </main>
</div>
<script>

function updateDateTime() {
    const dateElement = document.getElementById('current-date');
    const timeElement = document.getElementById('current-time');

    if (!dateElement || !timeElement) {
        return;
    }

    const now = new Date();

    const hari = [
        'Minggu', 'Senin', 'Selasa', 'Rabu',
        'Kamis', 'Jumat', 'Sabtu'
    ];

    const bulan = [
        'Januari', 'Februari', 'Maret', 'April',
        'Mei', 'Juni', 'Juli', 'Agustus',
        'September', 'Oktober', 'November', 'Desember'
    ];

    const namaHari = hari[now.getDay()];
    const tanggal = now.getDate();
    const namaBulan = bulan[now.getMonth()];
    const tahun = now.getFullYear();

    const jam = String(now.getHours()).padStart(2, '0');
    const menit = String(now.getMinutes()).padStart(2, '0');
    const detik = String(now.getSeconds()).padStart(2, '0');

    dateElement.textContent = `${namaHari}, ${tanggal} ${namaBulan} ${tahun}`;
    timeElement.textContent = `${jam}:${menit}:${detik}`;
}

updateDateTime();
setInterval(updateDateTime, 1000);

    lucide.createIcons();
</script>
</body>
</html>

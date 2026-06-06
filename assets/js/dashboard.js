(function () {
    var el = document.getElementById('live-datetime');
    if (!el) return;

    var hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    var bulan = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    function pad(n) {
        return n < 10 ? '0' + n : n;
    }

    function updateClock() {
        var d = new Date();
        var teks = hari[d.getDay()] + ', ' + pad(d.getDate()) + ' ' +
            bulan[d.getMonth()] + ' ' + d.getFullYear() + ' — ' +
            pad(d.getHours()) + ':' + pad(d.getMinutes()) + ':' + pad(d.getSeconds());
        el.textContent = teks;
    }

    updateClock();
    setInterval(updateClock, 1000);
})();

(function () {
    var canvas = document.getElementById('chartMasukKeluar');
    if (!canvas || typeof Chart === 'undefined') return;

    var raw = canvas.getAttribute('data-chart');
    if (!raw) return;

    var data = JSON.parse(raw);

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: data.labels,
            datasets: [
                {
                    label: 'Barang Masuk',
                    data: data.masuk,
                    backgroundColor: 'rgba(5, 150, 105, 0.75)',
                    borderRadius: 4
                },
                {
                    label: 'Barang Keluar',
                    data: data.keluar,
                    backgroundColor: 'rgba(217, 119, 6, 0.75)',
                    borderRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { boxWidth: 12, padding: 16, font: { size: 12 } }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 11 }, maxRotation: 45, minRotation: 0 }
                },
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 },
                    grid: { color: 'rgba(15, 23, 42, 0.06)' }
                }
            }
        }
    });
})();

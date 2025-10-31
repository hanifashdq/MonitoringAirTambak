<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Tambak Ikan Kelompok 12</title>


</head>
<body>
    
    <div class="container">
        <h1>Dashboard Kualitas Air</h1>

        <div class="data-card" id="card-suhu">
            <i class="icon">🌡️</i>
            <div class="data-info">
                <h2>Suhu Air</h2>
                <div class="data-value">
                    <span id="data-suhu">--</span> °C
                </div>
            </div>
        </div>

        <div class="data-card" id ="card-ph>>
        <i class="icon">💧</i>
            <div class="data-info">
                <h2>Tingkat pH</h2>
                <div class="data-value">
                    <span id="data-ph">--</span>
                </div>
            </div>
        </div>

        <div class="waktu-update">
            Terakhir diperbarui: </span><span id="data-waktu">--</span>
        </div>
    </div>

    <script>
        async function ambilDataTerbaru() {
            try {
                const response = await fetch('get_data_terbaru.php');
                const data = await response.json();

                if (data && data.suhu) {
                    document.getElementById('data-suhu').textContent = data.suhu;
                    document.getElementById('data-ph').textContent = data.ph;
                    document.getElementById('data-waktu').textContent = data.waktu;
                } else {
                    document.getElementById('data-suhu').textContent = "N/A";
                    document.getElementById('data-ph').textContent = "N/A";
                    document.getElementById('data-waktu').textContent = "Belum ada data";
                }

            } catch (error) {
                console.error('Gagal mengambil data:', error);
                document.getElementById('waktu-update').textContent = "Gagal terhubung ke server.";
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            ambilDataTerbaru();
            setInterval(ambilDataTerbaru, 3000);
        });
    </script>
    
</body>
</html>
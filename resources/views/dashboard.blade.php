
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | KARIER</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f5f8;
            color: #17243b;
        }

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: #17243b;
            color: white;
            padding: 28px 18px;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            color: #d9b66f;
            padding-left: 12px;
            margin-bottom: 8px;
        }

        .brand-desc {
            font-size: 10px;
            color: #aeb9ca;
            padding-left: 12px;
            line-height: 1.5;
            margin-bottom: 40px;
        }

        .menu-title {
            color: #8998ae;
            font-size: 11px;
            margin: 25px 12px 12px;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: #cbd4e2;
            padding: 13px 14px;
            border-radius: 8px;
            margin-bottom: 7px;
            font-size: 14px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #293b59;
            color: #e4c47e;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 25px;
        }

        .topbar p {
            color: #8993a4;
            font-size: 13px;
            margin-top: 7px;
        }

        .admin {
            background: white;
            padding: 12px 18px;
            border-radius: 9px;
            font-size: 13px;
        }

        .welcome {
            background: linear-gradient(120deg, #17243b, #293b59);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            color: #e4c47e;
            margin-bottom: 12px;
        }

        .welcome p {
            color: #d1d9e5;
            font-size: 14px;
            line-height: 1.8;
            max-width: 700px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 13px;
            box-shadow: 0 3px 15px rgba(0,0,0,.03);
        }

        .card-label {
            color: #8993a4;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .card h2 {
            font-size: 29px;
            color: #17243b;
        }

        .card small {
            display: block;
            color: #9aa3b1;
            margin-top: 9px;
            font-size: 11px;
        }

        .section-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 13px;
            box-shadow: 0 3px 15px rgba(0,0,0,.03);
        }

        .panel h3 {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #929baa;
            font-size: 12px;
            margin-bottom: 22px;
        }

        .chart-container {
            height: 260px;
            position: relative;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            min-width: 500px;
        }

        th {
            text-align: left;
            color: #8993a4;
            background: #f7f8fa;
            padding: 14px;
            font-weight: 600;
        }

        td {
            padding: 15px 14px;
            border-bottom: 1px solid #edf0f4;
        }

        .rank {
            background: #f5ead0;
            color: #8a6726;
            padding: 6px 10px;
            border-radius: 6px;
            font-weight: bold;
        }

        .score {
            font-weight: bold;
            color: #17243b;
        }

        .empty {
            text-align: center;
            color: #929baa;
            padding: 25px;
        }

        .footer {
            text-align: center;
            color: #9aa3b1;
            font-size: 11px;
            margin-top: 30px;
        }

        @media(max-width: 1000px) {
            .cards {
                grid-template-columns: 1fr;
            }

            .section-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 700px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
                padding: 18px;
            }

            .topbar {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">KARIER.</div>

    <div class="brand-desc">
        Kelola Analisis Ranking dan<br>
        Indikator Evaluasi Karyawan
    </div>

    <div class="menu">

        <div class="menu-title">MENU UTAMA</div>

        <a href="{{ route('dashboard') }}" class="active">
            Dashboard
        </a>

        <a href="{{ route('karyawan.index') }}">
            Data Karyawan
        </a>

        <a href="{{ route('kriteria.index') }}">
            Data Kriteria
        </a>

        <a href="{{ route('penilaian.index') }}">
            Data Penilaian
        </a>

        <div class="menu-title">PENGOLAHAN DATA</div>

        <a href="{{ route('hasil.index') }}">
            Perhitungan SAW
        </a>

        <a href="{{ route('hasil.index') }}">
            Hasil Ranking
        </a>

    </div>

</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Dashboard KARIER</h1>
            <p>Sistem Pendukung Keputusan Penentuan Karyawan Terbaik</p>
        </div>

        <div class="admin">
            Administrator
        </div>
    </div>

    <section class="welcome">
        <h2>Selamat Datang di KARIER!</h2>

        <p>
            KARIER merupakan sistem pendukung keputusan untuk membantu
            proses penentuan karyawan terbaik pada Parfume Elkiddos
            menggunakan metode Simple Additive Weighting (SAW).
            Sistem ini mengelola data karyawan, kriteria, penilaian,
            hingga menghasilkan perankingan berdasarkan nilai preferensi.
        </p>
    </section>

    <section class="cards">

        <div class="card">
            <p class="card-label">Total Karyawan</p>
            <h2>{{ $totalKaryawan }}</h2>
            <small>Jumlah seluruh karyawan terdaftar</small>
        </div>

        <div class="card">
            <p class="card-label">Total Kriteria</p>
            <h2>{{ $totalKriteria }}</h2>
            <small>Kriteria penilaian dalam metode SAW</small>
        </div>

        <div class="card">
            <p class="card-label">Karyawan Terhitung</p>
            <h2>{{ $totalRanking }}</h2>
            <small>Karyawan dengan penilaian lengkap</small>
        </div>

    </section>

    <section class="section-grid">

        <div class="panel">
            <h3>Grafik Nilai Preferensi</h3>
            <p class="subtitle">
                Perbandingan nilai preferensi setiap karyawan
            </p>

            <div class="chart-container">
                <canvas id="rankingChart"></canvas>
            </div>
        </div>

        <div class="panel">
            <h3>Informasi Metode SAW</h3>
            <p class="subtitle">Kriteria dan bobot penilaian</p>

            @foreach($kriterias as $kriteria)
                <div style="margin-bottom:17px;">
                    <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:7px;">
                        <span>{{ $kriteria->kode_kriteria }} - {{ $kriteria->nama_kriteria }}</span>
                        <strong>{{ $kriteria->bobot }}%</strong>
                    </div>

                    <div style="height:7px;background:#edf0f4;border-radius:10px;overflow:hidden;">
                        <div style="height:100%;width:{{ $kriteria->bobot }}%;background:#c5a15d;border-radius:10px;"></div>
                    </div>
                </div>
            @endforeach
        </div>

    </section>

    <section class="panel">

        <h3>Hasil Ranking Karyawan</h3>

        <p class="subtitle">
            Urutan karyawan berdasarkan nilai preferensi tertinggi
        </p>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>Ranking</th>
                        <th>Kode Karyawan</th>
                        <th>Nama Karyawan</th>
                        <th>Nilai Preferensi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($hasil as $index => $item)
                        <tr>
                            <td>
                                <span class="rank">{{ $index + 1 }}</span>
                            </td>

                            <td>
                                {{ $item['karyawan']->kode_karyawan }}
                            </td>

                            <td>
                                {{ $item['karyawan']->nama_karyawan }}
                            </td>

                            <td class="score">
                                {{ number_format($item['nilai'], 4) }}
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="4" class="empty">
                                Belum ada karyawan dengan penilaian lengkap.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>

        </div>

    </section>

    <div class="footer">
        KARIER — Parfume Elkiddos | Sistem Pendukung Keputusan Metode SAW
    </div>

</main>

<script>
    const rankingLabels = @json(
        collect($hasil)->map(fn($item) => $item['karyawan']->nama_karyawan)
    );

    const rankingValues = @json(
        collect($hasil)->map(fn($item) => round($item['nilai'], 4))
    );

    const ctx = document.getElementById('rankingChart');

    new Chart(ctx, {
        type: 'bar',

        data: {
            labels: rankingLabels,

            datasets: [{
                label: 'Nilai Preferensi',
                data: rankingValues,
                backgroundColor: '#c5a15d',
                borderRadius: 6,
                maxBarThickness: 45
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    max: 1,
                    ticks: {
                        stepSize: 0.2
                    }
                }
            }
        }
    });
</script>

</body>
</html>

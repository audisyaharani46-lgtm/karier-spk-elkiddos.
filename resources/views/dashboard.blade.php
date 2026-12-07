
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | KARIER</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --navy: #17243b;
            --navy-light: #293b59;
            --gold: #c6a45c;
            --gold-light: #e4c47e;
            --white: #ffffff;
            --muted: #8993a4;
            --border: #edf0f5;
        }

        body {
            min-height: 100vh;
            background: #f4f5f8;
            color: var(--navy);
            font-family: Arial, sans-serif;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: var(--navy);
            padding: 28px 18px;
            color: white;
            z-index: 1000;
            overflow-y: auto;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            color: #d9b66f;
            padding: 5px 12px 0;
            margin-bottom: 0;
        }

        .brand-desc {
            font-size: 10px;
            color: #aeb9ca;
            padding-left: 12px;
            line-height: 1.5;
            margin-bottom: 25px;
        }

        .menu-title {
            color: #8d9bb1;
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

        .menu a.active,
        .menu a:hover {
            background: var(--navy-light);
            color: var(--gold-light);
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,.12);
            padding: 18px 10px 0;
        }

        .sidebar-bottom p {
            font-size: 12px;
            color: #dce2eb;
            margin-bottom: 12px;
        }

        .logout {
            width: 100%;
            padding: 10px;
            background: transparent;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 6px;
            color: white;
            cursor: pointer;
            text-align: left;
        }

        .logout:hover {
            background: #263b54;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
            min-width: 0;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .topbar h2 {
            font-size: 25px;
            color: var(--navy);
        }

        .topbar p {
            color: var(--muted);
            margin-top: 7px;
            font-size: 14px;
        }

        .user-info {
            background: white;
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 13px;
            text-align: right;
            box-shadow: 0 3px 15px rgba(0,0,0,.03);
        }

        .user-info strong {
            display: block;
            margin-bottom: 4px;
        }

        .user-info span {
            display: block;
            color: #b58a35;
            font-size: 11px;
            text-transform: uppercase;
            font-weight: bold;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(0,0,0,.03);
        }

        .welcome {
            background: linear-gradient(120deg, #17243b, #293b59);
            border-radius: 12px;
            padding: 25px;
            color: white;
            margin-bottom: 25px;
            position: relative;
            overflow: hidden;
        }

        .welcome::after {
            content: "K";
            position: absolute;
            right: 35px;
            top: -35px;
            font-size: 190px;
            font-weight: bold;
            color: rgba(255,255,255,.04);
        }

        .welcome small {
            color: var(--gold-light);
            font-size: 10px;
            letter-spacing: 1px;
        }

        .welcome h1 {
            color: white;
            font-size: 23px;
            margin: 8px 0;
        }

        .welcome p {
            color: #e2e8f0;
            font-size: 13px;
            line-height: 1.7;
            max-width: 600px;
        }

        .section-title {
            font-size: 19px;
            color: var(--navy);
            margin-bottom: 16px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 15px rgba(0,0,0,.03);
        }

        .stat-card .label {
            color: var(--muted);
            font-size: 12px;
        }

        .stat-card .number {
            color: var(--navy);
            font-size: 28px;
            font-weight: bold;
            margin-top: 12px;
        }

        .stat-card .accent {
            width: 35px;
            height: 3px;
            background: var(--gold);
            margin-top: 12px;
        }

        /* Grafik dan ranking */
        .dashboard-bottom {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 20px;
            margin-top: 20px;
        }

        .chart-panel,
        .ranking-panel,
        .quick-panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 23px;
            min-width: 0;
            box-shadow: 0 3px 15px rgba(0,0,0,.03);
        }

        .chart-panel h3,
        .ranking-panel h3,
        .quick-panel h3 {
            color: var(--navy);
            font-size: 15px;
            margin-bottom: 18px;
        }

        .chart-area {
            height: 220px;
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            gap: 14px;
            border-bottom: 1px solid var(--border);
            padding: 10px 5px 0;
        }

        .chart-item {
            flex: 1;
            min-width: 0;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
        }

        .chart-value {
            font-size: 10px;
            color: var(--navy);
            font-weight: bold;
        }

        .chart-bar {
            width: 65%;
            max-width: 48px;
            min-height: 3px;
            background: linear-gradient(to top, #c6a45c, #e5d4a9);
            border-radius: 5px 5px 0 0;
        }

        .chart-labels {
            display: flex;
            justify-content: space-around;
            gap: 14px;
        }

        .chart-name {
            flex: 1;
            min-width: 0;
            font-size: 10px;
            color: #657184;
            text-align: center;
            margin-top: 9px;
            overflow-wrap: anywhere;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        table {
            width: 100%;
            min-width: 400px;
            border-collapse: collapse;
            background: white;
            text-align: left;
        }

        th {
            background: var(--navy);
            color: var(--gold-light);
            padding: 14px 12px;
            font-size: 12px;
            white-space: nowrap;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid var(--border);
            font-size: 13px;
            color: var(--navy);
        }

        tbody tr:hover {
            background: #faf8f2;
        }

        .rank {
            color: var(--gold);
            font-weight: bold;
        }

        .score {
            font-weight: bold;
            color: var(--navy);
        }

        .weight-status {
            padding: 12px 14px;
            border-radius: 7px;
            font-size: 12px;
            margin-bottom: 16px;
            line-height: 1.6;
        }

        .valid {
            background: #edf7f0;
            color: #267346;
        }

        .invalid {
            background: #fff3ed;
            color: #a64b27;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: var(--muted);
            font-size: 13px;
        }

        .quick-panel {
            margin-top: 20px;
        }

        .quick-link {
            display: block;
            padding: 15px;
            border: 1px solid var(--border);
            border-radius: 7px;
            margin-bottom: 10px;
            text-decoration: none;
            color: var(--navy);
            font-size: 13px;
            transition: .2s;
        }

        .quick-link:hover {
            border-color: var(--gold);
            background: #fcfaf5;
        }

        .quick-link span {
            display: block;
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        .footer {
            text-align: center;
            color: #9aa2ad;
            font-size: 11px;
            padding: 30px 0 10px;
        }

        .mobile-menu-button {
            display: none;
        }

        .sidebar-overlay {
            display: none;
        }

        @media(max-width: 900px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .dashboard-bottom {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 700px) {
            .mobile-menu-button {
                display: flex;
                position: fixed;
                top: 12px;
                left: 12px;
                z-index: 1200;
                width: 42px;
                height: 42px;
                align-items: center;
                justify-content: center;
                border: 0;
                border-radius: 9px;
                background: var(--navy);
                color: var(--gold-light);
                font-size: 23px;
                cursor: pointer;
                padding: 0;
            }

            .sidebar {
                width: 250px;
                max-width: 82vw;
                transform: translateX(-105%);
                transition: transform .25s ease;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 900;
                background: rgba(10,18,32,.48);
            }

            .main {
                margin-left: 0;
                padding: 70px 14px 20px;
                width: 100%;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
                gap: 12px;
                margin-bottom: 20px;
            }

            .topbar h2 {
                font-size: 21px;
            }

            .user-info {
                align-self: flex-end;
                padding: 9px 13px;
            }

            .content {
                padding: 16px;
                border-radius: 12px;
            }

            .welcome {
                padding: 20px;
            }

            .welcome h1 {
                font-size: 20px;
            }

            .dashboard-bottom {
                grid-template-columns: 1fr;
            }

            .chart-panel,
            .ranking-panel,
            .quick-panel {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

<button type="button"
    class="mobile-menu-button"
    id="mobileMenuButton"
    aria-label="Buka menu navigasi"
    aria-expanded="false"
    aria-controls="sidebar">☰</button>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar" id="sidebar">

    <div class="brand">KARIER</div>

    <div class="brand-desc">
        Kelola Analisis Ranking dan<br>
        Indikator Evaluasi Karyawan
    </div>

    <div class="menu">

        <div class="menu-title">MENU UTAMA</div>

        <a href="{{ route('dashboard') }}" class="active">Dashboard</a>
        <a href="{{ route('karyawan.index') }}">Data Karyawan</a>
        <a href="{{ route('kriteria.index') }}">Data Kriteria</a>
        <a href="{{ route('penilaian.index') }}">Data Penilaian</a>

        <div class="menu-title">PENGOLAHAN DATA</div>

        <a href="{{ route('hasil.index') }}">Perhitungan SAW</a>

        @if(strtolower(trim((string) auth()->user()->role)) === 'admin')
            <div class="menu-title">ADMINISTRASI</div>
            <a href="{{ route('users.index') }}">Manajemen Akun</a>
        @endif

    </div>

    <div class="sidebar-bottom">
        <p>{{ auth()->user()->name }}</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout">Keluar dari Sistem</button>
        </form>
    </div>

</aside>

<main class="main">

    <header class="topbar">
        <div>
            <h2>Dashboard</h2>
            <p>Ringkasan informasi dan aktivitas sistem KARIER</p>
        </div>

        <div class="user-info">
            <strong>{{ auth()->user()->name }}</strong>
            <span>{{ ucfirst(auth()->user()->role) }}</span>
        </div>
    </header>

    <section class="content">

        <div class="welcome">
            <small>SISTEM PENDUKUNG KEPUTUSAN</small>
            <h1>Selamat Datang di KARIER</h1>
            <p>
                Kelola Analisis Ranking dan Indikator Evaluasi Karyawan.
                Sistem ini membantu proses penilaian dan pemeringkatan
                karyawan terbaik menggunakan metode Simple Additive Weighting (SAW).
            </p>
        </div>

        <h3 class="section-title">Ringkasan Sistem</h3>

        <div class="stats">

            <div class="stat-card">
                <div class="label">Total Karyawan</div>
                <div class="number">{{ $totalKaryawan }}</div>
                <div class="accent"></div>
            </div>

            <div class="stat-card">
                <div class="label">Total Kriteria</div>
                <div class="number">{{ $totalKriteria }}</div>
                <div class="accent"></div>
            </div>

            <div class="stat-card">
                <div class="label">Hasil Ranking</div>
                <div class="number">{{ $totalRanking }}</div>
                <div class="accent"></div>
            </div>

        </div>

        @php
            $chartData = array_slice($hasil, 0, 5);
            $nilaiTertinggi = count($chartData) > 0
                ? max(array_column($chartData, 'nilai'))
                : 0;
        @endphp

        <div class="dashboard-bottom">

            {{-- GRAFIK NILAI PREFERENSI --}}
            <div class="chart-panel">

                <h3>Grafik Nilai Preferensi</h3>

                @if(!$bobotValid)

                    <div class="weight-status invalid">
                        Grafik belum dapat ditampilkan karena total bobot
                        kriteria belum mencapai 100%.
                        Pastikan total bobot tepat 100%.
                    </div>

                @elseif(count($chartData) === 0)

                    <div class="empty">
                        Belum ada data penilaian lengkap untuk ditampilkan.
                    </div>

                @else

                    <div class="chart-area">

                        @foreach($chartData as $item)

                            <div class="chart-item">

                                <span class="chart-value">
                                    {{ number_format($item['nilai'], 4) }}
                                </span>

                                <div
                                    class="chart-bar"
                                    style="height: {{ $nilaiTertinggi > 0 ? ($item['nilai'] / $nilaiTertinggi) * 100 : 0 }}%;">
                                </div>

                            </div>

                        @endforeach

                    </div>

                    <div class="chart-labels">

                        @foreach($chartData as $item)

                            <div class="chart-name">
                                {{ \Illuminate\Support\Str::limit($item['karyawan']->nama_karyawan, 12) }}
                            </div>

                        @endforeach

                    </div>

                @endif

            </div>

            {{-- TABEL DATA RANKING --}}
            <div class="ranking-panel">

                <h3>Data Ranking</h3>

                @if(!$bobotValid)

                    <div class="weight-status invalid">
                        Total bobot kriteria saat ini
                        {{ number_format($totalBobot, 2) }}%.
                        Pastikan total bobot tepat 100%.
                    </div>

                @elseif(count($hasil) === 0)

                    <div class="empty">
                        Belum ada hasil ranking. Pastikan penilaian
                        setiap karyawan sudah lengkap.
                    </div>

                @else

                    <div class="weight-status valid">
                        Total bobot kriteria valid (100%).
                        Perhitungan SAW dapat dilakukan.
                    </div>

                    <div class="table-wrap">

                        <table>
                            <thead>
                                <tr>
                                    <th>Ranking</th>
                                    <th>Nama Karyawan</th>
                                    <th>Nilai Preferensi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach(array_slice($hasil, 0, 5) as $index => $item)

                                    <tr>
                                        <td class="rank">
                                            {{ $index + 1 }}
                                        </td>

                                        <td>
                                            {{ $item['karyawan']->nama_karyawan }}
                                        </td>

                                        <td class="score">
                                            {{ number_format($item['nilai'], 4) }}
                                        </td>
                                    </tr>

                                @endforeach

                            </tbody>
                        </table>

                    </div>

                @endif

            </div>

        </div>

        {{-- AKSES CEPAT TETAP DIPERTAHANKAN --}}
        <div class="quick-panel">

            <h3>Akses Cepat</h3>

            <a href="{{ route('karyawan.index') }}" class="quick-link">
                Data Karyawan
                <span>Kelola informasi dan data karyawan</span>
            </a>

            <a href="{{ route('kriteria.index') }}" class="quick-link">
                Data Kriteria
                <span>Atur kriteria, bobot, dan atribut penilaian</span>
            </a>

            <a href="{{ route('penilaian.index') }}" class="quick-link">
                Data Penilaian
                <span>Kelola nilai karyawan berdasarkan kriteria</span>
            </a>

            <a href="{{ route('hasil.index') }}" class="quick-link">
                Perhitungan SAW
                <span>Lihat matriks normalisasi dan hasil ranking</span>
            </a>

            @if(strtolower(trim((string) auth()->user()->role)) === 'admin')

                <a href="{{ route('users.index') }}" class="quick-link">
                    Manajemen Akun
                    <span>Kelola akun Admin dan User</span>
                </a>

            @endif

        </div>

        <div class="footer">
            KARIER &copy; {{ date('Y') }} —
            Kelola Analisis Ranking dan Indikator Evaluasi Karyawan
        </div>

    </section>

</main>

<script>
(function () {

    const button = document.getElementById('mobileMenuButton');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (!button || !sidebar || !overlay) return;

    function closeMenu() {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
        button.setAttribute('aria-expanded', 'false');
    }

    button.addEventListener('click', function () {

        const opened = sidebar.classList.toggle('open');

        overlay.classList.toggle('show', opened);

        button.setAttribute(
            'aria-expanded',
            opened ? 'true' : 'false'
        );

    });

    overlay.addEventListener('click', closeMenu);

    sidebar.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', closeMenu);
    });

})();
</script>

</body>
</html>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Perhitungan SAW | KARIER</title>

    <style>
* {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f5f8;
            color: #202b3c;
        }

        :root {
            --navy: #14243a;
            --navy-light: #203752;
            --gold: #c6a45c;
            --gold-light: #e5d4a9;
            --white: #ffffff;
            --muted: #7d8795;
            --border: #e8eaf0;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--navy);
            color: white;
            padding: 28px 20px;
            display: flex;
            flex-direction: column;
        }

        /* BRAND KARIER */
.brand {
    font-size: 25px;
    font-weight: bold;
    color: #d9b66f;
    padding-left: 12px;
    margin-bottom: 8px;
    letter-spacing: 0;
}

.brand-desc {
    font-size: 10px;
    color: #aeb9ca;
    padding-left: 12px;
    line-height: 1.5;
    letter-spacing: 0;
    margin-bottom: 40px;
}

        .menu-title {
            color: #8795a8;
            font-size: 10px;
            letter-spacing: 1.5px;
            margin: 30px 12px 12px;
        }

        .menu a {
            display: block;
            color: #dce2eb;
            text-decoration: none;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 7px;
            font-size: 13px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: var(--navy-light);
            color: var(--gold-light);
        }

        .menu a.active {
            border-left: 3px solid var(--gold);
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
            min-height: 100vh;
        }

        .topbar {
            height: 75px;
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 38px;
        }

        .topbar h2 {
            font-size: 17px;
            color: var(--navy);
        }

        .user-info {
            font-size: 13px;
            color: #566274;
        }

        .content {
            padding: 35px 38px;
        }

        .welcome {
            background: linear-gradient(120deg, #14243a, #29435e);
            border-radius: 12px;
            padding: 32px;
            color: white;
            position: relative;
            overflow: hidden;
            margin-bottom: 28px;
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
            letter-spacing: 2px;
            font-size: 10px;
        }

        .welcome h1 {
            font-size: 25px;
            margin: 12px 0 9px;
        }

        .welcome p {
            color: #d2d9e2;
            font-size: 13px;
            line-height: 1.7;
            max-width: 600px;
        }

        .section-title {
            font-size: 16px;
            color: var(--navy);
            margin-bottom: 17px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border: 1px solid var(--border);
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(20,36,58,.03);
        }

        .stat-card .label {
            color: var(--muted);
            font-size: 12px;
        }

        .stat-card .number {
            font-size: 30px;
            font-weight: 700;
            color: var(--navy);
            margin-top: 12px;
        }

        .stat-card .accent {
            width: 35px;
            height: 3px;
            background: var(--gold);
            margin-top: 12px;
        }

        .grid-bottom {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 20px;
        }

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 23px;
            min-width: 0;
        }

        .panel h3 {
            color: var(--navy);
            font-size: 15px;
            margin-bottom: 18px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            text-align: left;
        }

        th {
            background: #f5f6f8;
            color: #657184;
            font-weight: 600;
            padding: 12px 10px;
        }

        td {
            padding: 13px 10px;
            border-bottom: 1px solid var(--border);
            color: #465365;
        }

        .rank {
            color: var(--gold);
            font-weight: bold;
        }

        .score {
            font-weight: 700;
            color: var(--navy);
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

        .footer {
            text-align: center;
            color: #9aa2ad;
            font-size: 11px;
            padding: 30px 0 10px;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .grid-bottom {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }

            .sidebar-bottom {
                margin-top: 20px;
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                padding: 0 18px;
            }

            .content {
                padding: 22px 16px;
            }

            .welcome {
                padding: 23px;
            }

            .welcome h1 {
                font-size: 21px;
            }
        }
    
/* KARIER SHARED DESIGN — aligned to Perhitungan SAW */
*{box-sizing:border-box}
html,body{min-height:100%;}
body{margin:0!important;background:#f4f5f8!important;color:#17243b!important;font-family:Arial,sans-serif!important}
.sidebar{position:fixed!important;top:0!important;left:0!important;width:250px!important;height:100vh!important;background:#17243b!important;padding:28px 18px!important;color:#fff!important;z-index:1000!important;overflow-y:auto!important;transition:transform .25s ease!important}
.brand,.brand h1{font-size:25px!important;font-weight:bold!important;letter-spacing:0!important;color:#d9b66f!important;padding-left:12px!important;margin:0 0 8px!important}
.brand p,.brand-desc{font-size:10px!important;color:#aeb9ca!important;padding-left:12px!important;line-height:1.5!important;letter-spacing:0!important;margin:0 0 40px!important}
.brand {padding: 5px 12px 0 !important;border-bottom: none !important;margin: 0 !important;}
.brand-desc {padding-left: 12px !important;margin: 0 0 25px !important;line-height: 1.5 !important;}
.menu-title{color:#8d9bb1!important;font-size:11px!important;margin:25px 12px 12px!important;letter-spacing:1px!important}
.menu a{display:block!important;text-decoration:none!important;color:#cbd4e2!important;padding:13px 14px!important;border-radius:8px!important;margin-bottom:7px!important;font-size:14px!important;border:0!important;transition:.2s!important}
.menu a.active,.menu a:hover{background:#293b59!important;color:#e4c47e!important}
.main{margin-left:250px!important;padding:35px!important;min-width:0!important;min-height:100vh!important;width:auto!important}
.topbar{display:flex!important;justify-content:space-between!important;align-items:center!important;gap:15px!important;margin:0 0 30px!important;padding:0!important;height:auto!important;background:transparent!important;border:0!important;box-shadow:none!important}
.topbar h1,.topbar h2{font-size:25px!important;line-height:1.3!important;font-weight:bold!important;color:#17243b!important;margin:0!important}
.topbar p{color:#8993a4!important;margin-top:7px!important;font-size:14px!important;line-height:1.5!important}
.user-info,.admin{background:#fff!important;padding:12px 18px!important;border-radius:10px!important;font-size:13px!important;text-align:right!important;box-shadow:0 3px 15px rgba(0,0,0,.03)!important;color:#17243b!important;white-space:normal!important}
.user-info strong,.admin strong{display:block!important;color:#17243b!important;margin-bottom:4px!important}
.user-info span,.admin span{display:block!important;color:#b58a35!important;font-size:11px!important;text-transform:uppercase!important;font-weight:bold!important;margin-top:0!important}
.content,.card,.panel{background:#fff!important;padding:25px!important;border-radius:14px!important;box-shadow:0 3px 15px rgba(0,0,0,.03)!important;margin:0 0 25px!important;border:0!important;min-width:0!important}
.content h2,.card h2,.panel h2{color:#17243b!important;font-size:19px!important;margin:0 0 10px!important}
.content-header{display:flex!important;justify-content:space-between!important;align-items:center!important;gap:15px!important;margin:0 0 20px!important}
.content-header h2{font-size:19px!important;margin:0 0 8px!important}
.content-header p,.description{color:#8993a4!important;font-size:13px!important;line-height:1.6!important;margin:0 0 20px!important}
.welcome{background:linear-gradient(120deg,#17243b,#293b59)!important;color:#fff!important;padding:25px!important;border-radius:12px!important;margin:0 0 25px!important}
.welcome small{color:#e4c47e!important;font-size:10px!important;letter-spacing:1px!important}
.welcome h1{color:#fff!important;font-size:23px!important;margin:8px 0!important}
.welcome p{color:#e2e8f0!important;font-size:13px!important;line-height:1.7!important;margin:0!important}
.section-title{font-size:19px!important;color:#17243b!important;margin:0 0 16px!important}
.stats,.grid-bottom{gap:16px!important}
.stat-card,.stat,.stat-box{background:#fff!important;border:1px solid #edf0f5!important;border-radius:12px!important;padding:20px!important;box-shadow:0 3px 15px rgba(0,0,0,.03)!important}
.label,.stat-card .label{color:#8993a4!important;font-size:12px!important}
.number,.stat-card .number{color:#17243b!important;font-size:28px!important;font-weight:bold!important}
.table-wrapper,.table-wrap{width:100%!important;overflow-x:auto!important;-webkit-overflow-scrolling:touch!important}
table{width:100%!important;border-collapse:collapse!important;min-width:600px!important;background:#fff!important}
th{background:#17243b!important;color:#e4c47e!important;padding:14px 12px!important;font-size:12px!important;text-align:left!important;white-space:nowrap!important}
td{padding:14px 12px!important;border-bottom:1px solid #edf0f5!important;font-size:13px!important;color:#17243b!important}
tbody tr:hover{background:#faf8f2!important}
.btn-add,.btn,.btn-save,.btn-primary,.btn-submit{display:inline-block!important;background:#17243b!important;color:#e4c47e!important;padding:12px 18px!important;border:0!important;border-radius:8px!important;text-decoration:none!important;font-size:13px!important;font-weight:bold!important;cursor:pointer!important;white-space:nowrap}
.btn-add:hover,.btn:hover,.btn-save:hover,.btn-primary:hover,.btn-submit:hover{background:#293b59!important;color:#e4c47e!important}
.btn-edit{background:#e8edf4!important;color:#17243b!important;border:0!important;border-radius:6px!important;padding:8px 12px!important}
.btn-delete{background:#fde8e7!important;color:#b83232!important;border:0!important;border-radius:6px!important;padding:8px 12px!important}
.success{background:#f0f8f2!important;border-left:4px solid #4d9b65!important;color:#356b45!important;padding:15px!important;border-radius:7px!important;font-size:13px!important;margin-bottom:20px!important}
.error,.alert.error{background:#fff2f2!important;border-left:4px solid #dc5555!important;color:#7f3030!important;padding:15px!important;border-radius:7px!important;font-size:13px!important;margin-bottom:20px!important}
.empty{text-align:center!important;padding:30px!important;color:#8993a4!important}
.mobile-header,.mobile-menu-button{display:none!important}
.sidebar-overlay,.overlay{display:none}
@media(max-width:700px){
 .mobile-menu-button,.menu-toggle{display:flex!important;position:fixed!important;top:12px!important;left:12px!important;z-index:1200!important;width:42px!important;height:42px!important;align-items:center!important;justify-content:center!important;border:0!important;border-radius:9px!important;background:#17243b!important;color:#e4c47e!important;font-size:23px!important;cursor:pointer!important;padding:0!important;box-shadow:0 3px 12px rgba(0,0,0,.18)!important}
 .mobile-header{display:none!important}
 .sidebar{width:250px!important;max-width:82vw!important;transform:translateX(-105%)!important;padding:28px 18px!important}
 .sidebar.open,.sidebar.show{transform:translateX(0)!important}
 .sidebar-overlay.show,.overlay.show{display:block!important;position:fixed!important;inset:0!important;z-index:900!important;background:rgba(10,18,32,.48)!important}
 .main{margin-left:0!important;padding:70px 14px 20px!important;width:100%!important}
 .topbar{align-items:flex-start!important;flex-direction:column!important;gap:12px!important;margin-bottom:20px!important}
 .topbar h1,.topbar h2{font-size:21px!important}
 .topbar p{font-size:13px!important}
 .user-info,.admin{align-self:flex-end!important;padding:9px 13px!important}
 .content,.card,.panel{padding:16px!important;border-radius:12px!important;margin-bottom:16px!important}
 .content h2,.card h2,.panel h2{font-size:17px!important}
 .content-header{align-items:flex-start!important;flex-direction:column!important;margin-bottom:18px!important}
 .content-header p,.description{font-size:12px!important}
 .btn-add{width:100%!important;text-align:center!important}
 .table-wrapper,.table-wrap{overflow-x:auto!important}
 table{min-width:600px!important}
 .welcome{padding:20px!important}
 .welcome h1{font-size:20px!important}
 .stats{grid-template-columns:1fr!important}
 .grid-bottom{grid-template-columns:1fr!important}
}


/* SAW-only components styled to match Dashboard */
.card { background:#fff; padding:25px; border-radius:14px; box-shadow:0 3px 15px rgba(0,0,0,.03); margin:0 0 25px; border:0; min-width:0; }
.card h2 { color:#17243b; font-size:19px; margin:0 0 10px; }
.description { color:#8993a4; font-size:13px; line-height:1.6; margin:0 0 20px; }
.info { background:#f7f5ef; border-left:4px solid #c6a45c; color:#536078; padding:15px; border-radius:7px; font-size:13px; line-height:1.7; margin-bottom:20px; }
.warning { background:#fff2f2; border-left:4px solid #dc5555; color:#7f3030; padding:15px; border-radius:7px; font-size:13px; line-height:1.7; margin-bottom:20px; }
.success { background:#f0f8f2; border-left:4px solid #4d9b65; color:#356b45; padding:15px; border-radius:7px; font-size:13px; margin-bottom:20px; }
.table-wrapper { width:100%; overflow-x:auto; -webkit-overflow-scrolling:touch; }
table { width:100%; border-collapse:collapse; min-width:600px; background:#fff; }
th { background:#17243b; color:#e4c47e; padding:14px 12px; font-size:12px; text-align:left; white-space:nowrap; }
td { padding:14px 12px; border-bottom:1px solid #edf0f5; font-size:13px; color:#17243b; }
tbody tr:hover { background:#faf8f2; }
.value { color:#b58a35; font-weight:bold; }
.ranking-first { background:#fff9eb; }
.rank { display:inline-block; background:#e8edf4; color:#17243b; padding:7px 12px; border-radius:20px; font-weight:bold; }
.rank-first { background:#e4c47e; color:#17243b; }
.empty { text-align:center; padding:30px; color:#8993a4; }
.back,.print-button { display:inline-block; background:#17243b; color:#e4c47a; padding:12px 18px; border:0; border-radius:8px; text-decoration:none; font-size:13px; font-weight:bold; cursor:pointer; white-space:nowrap; }
.back:hover,.print-button:hover { background:#293b59; color:#e4c47e; }
.print-button { margin-bottom:14px; }
.ranking-table-wrapper { margin-bottom:24px; }
.print-header { display:none; }
@media print {
 @page { size:A4 landscape; margin:15mm; }
 body { background:#fff!important; }
 .sidebar,.user-info,.back,.print-button,.mobile-menu-button,.sidebar-overlay { display:none!important; }
 .main { margin:0!important; padding:0!important; }
 .topbar { margin-bottom:15px!important; }
 .content,.card { box-shadow:none!important; break-inside:avoid; }
 .table-wrapper { overflow:visible!important; }
 table { min-width:0!important; width:100%!important; }
 th,td { font-size:10px!important; padding:8px!important; }
 .print-header { display:block!important; margin-bottom:22px; padding-bottom:12px; border-bottom:2px solid #c6a45c; }
}

</style>
</head>
<body>
<button type="button" class="mobile-menu-button" id="mobileMenuButton" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="sidebar">☰</button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

    <aside class="sidebar" id="sidebar">


<div class="brand">KARIER</div>

    <div class="brand-desc">
        Kelola Analisis Ranking dan<br>
        Indikator Evaluasi Karyawan
    </div>

    <div class="menu">

        <div class="menu-title">MENU UTAMA</div>

        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('karyawan.index') }}">Data Karyawan</a>
        <a href="{{ route('kriteria.index') }}">Data Kriteria</a>
        <a href="{{ route('penilaian.index') }}">Data Penilaian</a>

        <div class="menu-title">PENGOLAHAN DATA</div>

        <a href="{{ route('hasil.index') }}" class="active">Perhitungan SAW</a>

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
            <h2>Hasil Perhitungan SAW</h2>
            <p>
                Sistem Pendukung Keputusan Penentuan Karyawan Terbaik
                Parfume Elkiddos
            </p>
        </div>

        <div class="user-info">
            <strong>{{ auth()->user()->name }}</strong>
            <span>{{ ucfirst(auth()->user()->role) }}</span>
        </div>
    </header>
<section class="content">
<section class="card">

        <h2>Metode Simple Additive Weighting</h2>

        <p class="description">
            Perhitungan dilakukan melalui proses normalisasi matriks
            berdasarkan atribut benefit dan cost, kemudian dikalikan
            dengan bobot masing-masing kriteria untuk memperoleh
            nilai preferensi.
        </p>

        <div class="info">
            <strong>Keterangan:</strong><br>
            Benefit = nilai semakin besar semakin baik.<br>
            Cost = nilai semakin kecil semakin baik.<br>
            Bobot kriteria harus memiliki total tepat 100%.
        </div>

    </section>

    @if(!$bobotValid)

        <section class="card">
            <div class="warning">
                <strong>Perhitungan SAW Belum Dapat Dilakukan</strong>

                @if($kriterias->isEmpty())
                    <p>
                        Belum ada kriteria yang terdaftar.
                        Silakan tambahkan kriteria terlebih dahulu.
                    </p>
                @else
                    <p>
                        Total bobot kriteria saat ini adalah
                        <strong>{{ number_format($totalBobot, 2) }}%</strong>.
                    </p>

                    <p>
                        Total bobot harus tepat 100% agar perhitungan
                        SAW dapat dilakukan. Silakan sesuaikan bobot
                        melalui menu Data Kriteria.
                    </p>
                @endif

            </div>
        </section>

    @else

        <section class="card">
            <div class="success">
                <strong>Bobot Kriteria Valid</strong><br>
                Total bobot saat ini adalah
                {{ number_format($totalBobot, 2) }}%.
                Perhitungan SAW dapat dilakukan.
            </div>
        </section>

        <section class="card">

            <h2>1. Matriks Normalisasi (R)</h2>

            <p class="description">
                Hasil normalisasi nilai setiap karyawan berdasarkan
                nilai maksimum atau minimum pada masing-masing kriteria.
            </p>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Karyawan</th>
                            <th>Nama Karyawan</th>

                            @foreach($kriterias as $kriteria)
                                <th>{{ $kriteria->kode_kriteria }}</th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($matriksNormalisasi as $index => $baris)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    {{ $baris['karyawan']->kode_karyawan }}
                                </td>

                                <td>
                                    {{ $baris['karyawan']->nama_karyawan }}
                                </td>

                                @foreach($kriterias as $kriteria)
                                    <td class="value">
                                        {{ number_format($baris['nilai'][$kriteria->id], 4) }}
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ 3 + $kriterias->count() }}" class="empty">
                                    Belum ada karyawan dengan penilaian lengkap.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </section>

    @endif

    <section class="card">

        <h2>2. Bobot Kriteria (W)</h2>

        <p class="description">
            Bobot yang digunakan dalam proses perhitungan
            nilai preferensi setiap karyawan.
        </p>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Kode Kriteria</th>
                        <th>Nama Kriteria</th>
                        <th>Atribut</th>
                        <th>Bobot</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($kriterias as $kriteria)
                        <tr>
                            <td>{{ $kriteria->kode_kriteria }}</td>
                            <td>{{ $kriteria->nama_kriteria }}</td>
                            <td>{{ ucfirst($kriteria->atribut) }}</td>
                            <td class="value">
                                {{ number_format((float) $kriteria->bobot, 2) }}%
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty">
                                Belum ada kriteria yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if($kriterias->isNotEmpty())
                    <tfoot>
                        <tr>
                            <td colspan="3">
                                <strong>Total Bobot</strong>
                            </td>
                            <td class="value">
                                <strong>{{ number_format($totalBobot, 2) }}%</strong>
                            </td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

    </section>

    @if($bobotValid)

        <section class="card">

            <h2>3. Nilai Preferensi (V)</h2>

            <p class="description">
                Nilai preferensi diperoleh dari penjumlahan hasil
                perkalian nilai normalisasi dengan bobot setiap kriteria.
            </p>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Karyawan</th>
                            <th>Nama Karyawan</th>
                            <th>Nilai Preferensi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($hasil as $index => $data)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    {{ $data['karyawan']->kode_karyawan }}
                                </td>

                                <td>
                                    {{ $data['karyawan']->nama_karyawan }}
                                </td>

                                <td class="value">
                                    {{ number_format($data['nilai'], 4) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty">
                                    Belum ada nilai preferensi yang dapat dihitung.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </section>

        <section class="card">

            <div class="print-header">
                <h2>Laporan Hasil Ranking Karyawan</h2>
                <p><strong>KARIER — Parfume Elkiddos</strong></p>
                <p>Metode: Simple Additive Weighting (SAW)</p>
                <p>Tanggal cetak: {{ now()->format('d-m-Y H:i') }}</p>
            </div>

            <h2>4. Hasil Ranking Karyawan</h2>

            <p class="description">
                Urutan karyawan berdasarkan nilai preferensi,
                dari nilai tertinggi hingga terendah.
            </p>

            <button type="button" class="print-button" onclick="window.print()">
                Cetak Hasil Ranking / Simpan PDF
            </button>

            <div class="table-wrapper ranking-table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Peringkat</th>
                            <th>Kode Karyawan</th>
                            <th>Nama Karyawan</th>
                            <th>Jabatan</th>
                            <th>Nilai Preferensi</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($hasil as $index => $data)
                            <tr class="{{ $index === 0 ? 'ranking-first' : '' }}">
                                <td>
                                    <span class="rank {{ $index === 0 ? 'rank-first' : '' }}">
                                        {{ $index + 1 }}
                                    </span>
                                </td>

                                <td>
                                    {{ $data['karyawan']->kode_karyawan }}
                                </td>

                                <td>
                                    {{ $data['karyawan']->nama_karyawan }}
                                </td>

                                <td>
                                    {{ $data['karyawan']->jabatan }}
                                </td>

                                <td class="value">
                                    {{ number_format($data['nilai'], 4) }}
                                </td>

                                <td>
                                    {{ $index === 0 ? 'Peringkat Teratas' : 'Kandidat' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty">
                                    Belum ada hasil ranking.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <a href="{{ route('dashboard') }}" class="back">
                Kembali ke Dashboard
            </a>

        </section>

    @endif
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
        const isOpen = sidebar.classList.toggle('open');
        overlay.classList.toggle('show', isOpen);
        button.setAttribute('aria-expanded', String(isOpen));
    });

    overlay.addEventListener('click', closeMenu);
    sidebar.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', closeMenu);
    });
    window.addEventListener('resize', function () {
        if (window.innerWidth > 700) closeMenu();
    });
})();
</script>
</body>
</html>

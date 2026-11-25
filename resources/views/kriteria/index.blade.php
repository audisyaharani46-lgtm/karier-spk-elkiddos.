
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kriteria | KARIER</title>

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
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: #17243b;
            padding: 28px 18px;
            color: white;
            z-index: 1000;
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
            margin-top: 7px;
            font-size: 14px;
        }

        .admin {
            background: white;
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 13px;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(0,0,0,.03);
        }

        .content-header {
            margin-bottom: 25px;
        }

        .content-header h2 {
            font-size: 19px;
            margin-bottom: 8px;
        }

        .content-header p {
            color: #8993a4;
            font-size: 13px;
            line-height: 1.6;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 550px;
        }

        th {
            background: #17243b;
            color: #e4c47e;
            font-size: 12px;
            text-align: left;
            padding: 15px 12px;
        }

        td {
            padding: 16px 12px;
            border-bottom: 1px solid #edf0f5;
            font-size: 13px;
        }

        tbody tr:hover {
            background: #faf8f2;
        }

        .code {
            font-weight: bold;
            color: #17243b;
        }

        .weight {
            font-weight: bold;
            color: #b58a35;
        }

        .benefit {
            display: inline-block;
            background: #e3f5e9;
            color: #247443;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
        }

        .cost {
            display: inline-block;
            background: #fff0e5;
            color: #b45b25;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
        }

        .total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f7f5ef;
            padding: 18px;
            border-radius: 9px;
            margin-top: 22px;
            border-left: 4px solid #d9b66f;
        }

        .total strong {
            color: #17243b;
            font-size: 14px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #8993a4;
        }

        @media(max-width: 850px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
                padding: 20px;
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

        <a href="{{ route('dashboard') }}">
            Dashboard
        </a>

        <a href="{{ route('karyawan.index') }}">
            Data Karyawan
        </a>

        <a href="{{ route('kriteria.index') }}" class="active">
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
            <h1>Data Kriteria</h1>
            <p>Kelola kriteria penilaian karyawan Parfume Elkiddos</p>
        </div>

        <div class="admin">Administrator</div>
    </div>

    <section class="content">

        <div class="content-header">
            <h2>Daftar Kriteria Penilaian</h2>

            <p>
                Kriteria dan bobot yang digunakan dalam metode
                Simple Additive Weighting (SAW).
            </p>
        </div>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Kriteria</th>
                        <th>Nama Kriteria</th>
                        <th>Bobot</th>
                        <th>Atribut</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($kriterias as $kriteria)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="code">
                                {{ $kriteria->kode_kriteria }}
                            </td>

                            <td>
                                {{ $kriteria->nama_kriteria }}
                            </td>

                            <td class="weight">
                                {{ number_format($kriteria->bobot, 0) }}%
                            </td>

                            <td>
                                @if($kriteria->atribut === 'benefit')
                                    <span class="benefit">Benefit</span>
                                @else
                                    <span class="cost">Cost</span>
                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada data kriteria.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        <div class="total">
            <strong>Total Bobot Kriteria</strong>

            <strong>
                {{ number_format($kriterias->sum('bobot'), 0) }}%
            </strong>
        </div>

    </section>

</main>

</body>
</html>

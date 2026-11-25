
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
            color: #17243b;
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

        .card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(0,0,0,.03);
            margin-bottom: 25px;
        }

        .card h2 {
            color: #17243b;
            font-size: 19px;
            margin-bottom: 10px;
        }

        .description {
            color: #8993a4;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th {
            background: #17243b;
            color: #e4c47e;
            padding: 14px 12px;
            font-size: 12px;
            text-align: left;
            white-space: nowrap;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid #edf0f5;
            font-size: 13px;
        }

        tbody tr:hover {
            background: #faf8f2;
        }

        .number {
            font-weight: bold;
            color: #17243b;
        }

        .value {
            color: #b58a35;
            font-weight: bold;
        }

        .ranking-first {
            background: #fff9eb;
        }

        .rank {
            display: inline-block;
            background: #e8edf3;
            color: #17243b;
            padding: 6px 11px;
            border-radius: 20px;
            font-weight: bold;
        }

        .rank-first {
            background: #d9b66f;
            color: #17243b;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #8993a4;
        }

        .info {
            background: #f7f5ef;
            border-left: 4px solid #d9b66f;
            padding: 15px;
            border-radius: 7px;
            color: #536078;
            font-size: 13px;
            line-height: 1.7;
        }

        .back {
            display: inline-block;
            background: #17243b;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            margin-top: 15px;
            transition: .2s;
        }

        .back:hover {
            background: #293b59;
            color: #e4c47e;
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

        <a href="{{ route('kriteria.index') }}">
            Data Kriteria
        </a>

        <a href="{{ route('penilaian.index') }}">
            Data Penilaian
        </a>

        <div class="menu-title">PENGOLAHAN DATA</div>

        <a href="{{ route('hasil.index') }}" class="active">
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
            <h1>Hasil Perhitungan SAW</h1>
            <p>
                Sistem Pendukung Keputusan Penentuan Karyawan Terbaik
                Parfume Elkiddos
            </p>
        </div>

        <div class="admin">Administrator</div>
    </div>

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
            Bobot kriteria menggunakan persentase dari total 100%.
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
                    @foreach($kriterias as $kriteria)
                        <tr>
                            <td>{{ $kriteria->kode_kriteria }}</td>
                            <td>{{ $kriteria->nama_kriteria }}</td>
                            <td>{{ ucfirst($kriteria->atribut) }}</td>
                            <td class="value">
                                {{ number_format($kriteria->bobot / 100, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </section>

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

        <h2>4. Hasil Ranking Karyawan</h2>

        <p class="description">
            Urutan karyawan berdasarkan nilai preferensi,
            dari nilai tertinggi hingga terendah.
        </p>

        <div class="table-wrapper">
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

</main>

</body>
</html>

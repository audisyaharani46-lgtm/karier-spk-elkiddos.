
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penilaian | KARIER</title>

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
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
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

        .btn-add {
            display: inline-block;
            background: #17243b;
            color: white;
            padding: 12px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            white-space: nowrap;
            transition: .2s;
        }

        .btn-add:hover {
            background: #293b59;
            color: #e4c47e;
        }

        .success {
            background: #e3f5e9;
            color: #247443;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            background: #17243b;
            color: #e4c47e;
            font-size: 12px;
            text-align: left;
            padding: 15px 12px;
            white-space: nowrap;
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

        .progress {
            color: #b58a35;
            font-weight: bold;
        }

        .complete {
            display: inline-block;
            background: #e3f5e9;
            color: #247443;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
        }

        .incomplete {
            display: inline-block;
            background: #fff2df;
            color: #a66b1f;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
        }

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-edit,
        .btn-delete {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            border: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-edit {
            background: #e8edf4;
            color: #17243b;
        }

        .btn-edit:hover {
            background: #d8e0ec;
        }

        .btn-delete {
            background: #fde8e7;
            color: #b83232;
        }

        .btn-delete:hover {
            background: #fbd4d2;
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

            .content-header {
                align-items: flex-start;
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

        <a href="{{ route('dashboard') }}">
            Dashboard
        </a>

        <a href="{{ route('karyawan.index') }}">
            Data Karyawan
        </a>

        <a href="{{ route('kriteria.index') }}">
            Data Kriteria
        </a>

        <a href="{{ route('penilaian.index') }}" class="active">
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
            <h1>Data Penilaian</h1>
            <p>Kelola penilaian kinerja karyawan Parfume Elkiddos</p>
        </div>

        <div class="admin">Administrator</div>
    </div>

    <section class="content">

        <div class="content-header">

            <div>
                <h2>Daftar Penilaian Karyawan</h2>

                <p>
                    Daftar penilaian berdasarkan lima kriteria
                    metode Simple Additive Weighting (SAW).
                </p>
            </div>

            <a href="{{ route('penilaian.create') }}" class="btn-add">
                + Tambah Penilaian
            </a>

        </div>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Karyawan</th>
                        <th>Nama Karyawan</th>
                        <th>Jumlah Kriteria Dinilai</th>
                        <th>Status Penilaian</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($karyawans as $index => $karyawan)

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td class="code">
                                {{ $karyawan->kode_karyawan }}
                            </td>

                            <td>
                                {{ $karyawan->nama_karyawan }}
                            </td>

                            <td class="progress">
                                {{ $karyawan->penilaians->count() }} / 5
                            </td>

                            <td>
                                @if($karyawan->penilaians->count() >= 5)
                                    <span class="complete">
                                        Lengkap
                                    </span>
                                @else
                                    <span class="incomplete">
                                        Belum Lengkap
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <a href="{{ route('penilaian.edit', $karyawan->id) }}"
                                       class="btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('penilaian.destroy', $karyawan->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus seluruh penilaian karyawan ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada data karyawan.
                                Silakan tambahkan data karyawan terlebih dahulu.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

    </section>

</main>

</body>
</html>

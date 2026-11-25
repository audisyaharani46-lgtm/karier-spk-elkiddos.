
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Karyawan | KARIER</title>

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
            margin-bottom: 7px;
        }

        .content-header p {
            font-size: 12px;
            color: #8993a4;
        }

        .btn-add {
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
            min-width: 650px;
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
            padding: 15px 12px;
            border-bottom: 1px solid #edf0f5;
            font-size: 13px;
        }

        tbody tr:hover {
            background: #faf8f2;
        }

        .btn-edit {
            color: #b58a35;
            text-decoration: none;
            margin-right: 12px;
            font-weight: bold;
        }

        .btn-delete {
            color: #d34c4c;
            border: none;
            background: none;
            cursor: pointer;
            font-size: 13px;
        }

        .empty {
            text-align: center;
            color: #8993a4;
            padding: 35px;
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

        <a href="{{ route('karyawan.index') }}" class="active">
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
            <h1>Data Karyawan</h1>
            <p>Kelola informasi karyawan Parfume Elkiddos</p>
        </div>

        <div class="admin">Administrator</div>
    </div>

    <section class="content">

        <div class="content-header">
            <div>
                <h2>Daftar Karyawan</h2>
                <p>Informasi karyawan yang terdaftar dalam sistem KARIER.</p>
            </div>

            <a href="{{ route('karyawan.create') }}" class="btn-add">
                + Tambah Karyawan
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
                        <th>Jabatan</th>
                        <th>No. Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($karyawans as $karyawan)

                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $karyawan->kode_karyawan }}</td>
                            <td>{{ $karyawan->nama_karyawan }}</td>
                            <td>{{ $karyawan->jabatan }}</td>
                            <td>{{ $karyawan->no_telepon ?? '-' }}</td>

                            <td>
                                <a href="{{ route('karyawan.edit', $karyawan->id) }}"
                                   class="btn-edit">
                                    Edit
                                </a>

                                <form action="{{ route('karyawan.destroy', $karyawan->id) }}"
                                      method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete">
                                        Hapus
                                    </button>

                                </form>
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

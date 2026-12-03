
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Penilaian | KARIER</title>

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
            gap: 15px;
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
            text-align: center;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .admin span {
            display: block;
            margin-top: 5px;
            color: #c2933d;
            font-size: 11px;
            text-transform: uppercase;
        }

        .content {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(0,0,0,.03);
            max-width: 1100px;
        }

        .content h2 {
            font-size: 20px;
            margin-bottom: 10px;
        }

        .description {
            color: #8993a4;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .employee-info {
            background: #f4f5f8;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 14px;
            line-height: 1.8;
        }

        .criteria-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .criteria-card {
            background: #f6f7fa;
            border: 1px solid #e8ebf1;
            border-radius: 10px;
            padding: 20px;
        }

        .criteria-card label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .weight {
            font-size: 12px;
            color: #718096;
            margin-bottom: 12px;
        }

        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #d5dce8;
            border-radius: 7px;
            background: white;
            color: #17243b;
            font-size: 13px;
        }

        select:focus {
            outline: none;
            border-color: #d9b66f;
        }

        .error {
            color: #c0392b;
            font-size: 12px;
            margin-top: 6px;
        }

        .error-box {
            background: #fdeaea;
            color: #c0392b;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .notice {
            background: #fff2df;
            color: #95621f;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.6;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 28px;
            flex-wrap: wrap;
        }

        .btn-save,
        .btn-back {
            display: inline-block;
            padding: 12px 22px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .btn-save {
            background: #d9b66f;
            color: #17243b;
        }

        .btn-save:hover {
            background: #c9a456;
        }

        .btn-back {
            background: #e8edf4;
            color: #17243b;
        }

        .btn-back:hover {
            background: #dce3ec;
        }

        @media(max-width: 850px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
                padding: 20px;
            }

            .criteria-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 600px) {
            .main {
                padding: 15px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .content {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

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

        <a href="{{ route('penilaian.index') }}" class="active">
            Data Penilaian
        </a>

        <div class="menu-title">PENGOLAHAN DATA</div>

        <a href="{{ route('hasil.index') }}">Perhitungan SAW</a>

        @if(auth()->user()->isAdmin())
            <div class="menu-title">ADMINISTRASI</div>

            <a href="{{ route('users.index') }}">Manajemen Akun</a>
        @endif

    </div>

</aside>

<main class="main">

    <div class="topbar">

        <div>
            <h1>Edit Penilaian</h1>
            <p>Perbarui penilaian kinerja karyawan Parfume Elkiddos</p>
        </div>

        <div class="admin">
            <strong>{{ auth()->user()->name }}</strong>
            <span>{{ ucfirst(auth()->user()->role) }}</span>
        </div>

    </div>

    <section class="content">

        <h2>Form Edit Penilaian</h2>

        <p class="description">
            Silakan perbarui nilai kriteria karyawan berikut
            berdasarkan skala penilaian 1 sampai 5.
        </p>

        <div class="employee-info">
            <strong>Kode Karyawan:</strong>
            {{ $karyawan->kode_karyawan }}

            <br>

            <strong>Nama Karyawan:</strong>
            {{ $karyawan->nama_karyawan }}
        </div>

        @if($errors->any())
            <div class="error-box">
                <strong>Penilaian belum berhasil diperbarui.</strong>

                <ul style="margin: 8px 0 0 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($kriterias->isEmpty())

            <div class="notice">
                Belum ada kriteria penilaian.
                Silakan tambahkan kriteria terlebih dahulu
                sebelum memperbarui penilaian.
            </div>

        @else

            <form
                action="{{ route('penilaian.update', $karyawan->id) }}"
                method="POST"
            >

                @csrf
                @method('PUT')

                <div class="criteria-grid">

                    @foreach($kriterias as $kriteria)

                        @php
                            $penilaian = $karyawan->penilaians
                                ->firstWhere('kriteria_id', $kriteria->id);

                            $nilaiSekarang = (int) old(
                                'nilai.'.$kriteria->id,
                                $penilaian ? $penilaian->nilai : 0
                            );
                        @endphp

                        <div class="criteria-card">

                            <label for="nilai_{{ $kriteria->id }}">
                                {{ $kriteria->kode_kriteria }} -
                                {{ $kriteria->nama_kriteria }}
                            </label>

                            <div class="weight">
                                Bobot:
                                {{ number_format((float) $kriteria->bobot, 2, ',', '.') }}%
                            </div>

                            <select
                                name="nilai[{{ $kriteria->id }}]"
                                id="nilai_{{ $kriteria->id }}"
                                required
                            >

                                <option value="" {{ $nilaiSekarang === 0 ? 'selected' : '' }}>
                                    Pilih Nilai
                                </option>

                                <option value="1" {{ $nilaiSekarang === 1 ? 'selected' : '' }}>
                                    1 - Sangat Kurang
                                </option>

                                <option value="2" {{ $nilaiSekarang === 2 ? 'selected' : '' }}>
                                    2 - Kurang
                                </option>

                                <option value="3" {{ $nilaiSekarang === 3 ? 'selected' : '' }}>
                                    3 - Cukup
                                </option>

                                <option value="4" {{ $nilaiSekarang === 4 ? 'selected' : '' }}>
                                    4 - Baik
                                </option>

                                <option value="5" {{ $nilaiSekarang === 5 ? 'selected' : '' }}>
                                    5 - Sangat Baik
                                </option>

                            </select>

                            @error('nilai.'.$kriteria->id)
                                <div class="error">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    @endforeach

                </div>

                <div class="buttons">

                    <button type="submit" class="btn-save">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('penilaian.index') }}" class="btn-back">
                        Kembali
                    </a>

                </div>

            </form>

        @endif

    </section>

</main>

</body>
</html>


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
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(0,0,0,.03);
        }

        .content h2 {
            font-size: 20px;
            margin-bottom: 10px;
        }

        .content p {
            color: #8993a4;
            font-size: 13px;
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

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 28px;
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

        <a href="{{ route('hasil.index') }}">Hasil Ranking</a>

    </div>

</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Edit Penilaian</h1>
            <p>Perbarui penilaian kinerja karyawan Parfume Elkiddos</p>
        </div>

        <div class="admin">Administrator</div>
    </div>

    <section class="content">

        <h2>Form Edit Penilaian</h2>

        <p>Silakan perbarui nilai kriteria karyawan berikut.</p>

        <div class="employee-info">
            <strong>Kode Karyawan:</strong>
            {{ $karyawan->kode_karyawan }}
            <br>

            <strong>Nama Karyawan:</strong>
            {{ $karyawan->nama_karyawan }}
        </div>

        @if($errors->any())
            <div class="error" style="margin-bottom: 20px;">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('penilaian.update', $karyawan->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="criteria-grid">

                @foreach($kriterias as $kriteria)

                    @php
                        $penilaian = $karyawan->penilaians
                            ->firstWhere('kriteria_id', $kriteria->id);

                        $nilaiSekarang = old(
                            'nilai.'.$kriteria->id,
                            $penilaian ? $penilaian->nilai : ''
                        );
                    @endphp

                    <div class="criteria-card">

                        <label>
                            {{ $kriteria->kode_kriteria }} -
                            {{ $kriteria->nama_kriteria }}
                        </label>

                        <div class="weight">
                            Bobot: {{ number_format($kriteria->bobot, 2) }}%
                        </div>

                        <select name="nilai[{{ $kriteria->id }}]" required>

                            <option value="">Pilih Nilai</option>

                            @foreach([1, 2, 3, 4, 5] as $nilai)

                                <option value="{{ $nilai }}"
                                    {{ (string) (int) $nilaiSekarang === (string) $nilai ? 'selected' : '' }}>
                                    {{ $nilai }}
                                </option>

                            @endforeach

                        </select>

                        @error('nilai.'.$kriteria->id)
                            <div class="error">{{ $message }}</div>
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

    </section>

</main>

</body>
</html>

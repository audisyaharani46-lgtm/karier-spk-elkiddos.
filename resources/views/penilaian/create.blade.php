
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Penilaian | KARIER</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fa;
            color: #263247;
        }

        /* SIDEBAR */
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
            cursor: pointer;
            transition: .2s;
        }

        .menu a.active,
        .menu a:hover {
            background: #293b59;
            color: #e4c47e;
        }

        /* MAIN CONTENT */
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

        /* FORM CARD */
        .card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.03);
        }

        .card h2 {
            color: #17243b;
            margin-bottom: 25px;
            font-size: 21px;
        }

        .card h3 {
            color: #17243b;
            margin: 25px 0 18px;
            font-size: 17px;
        }

        label {
            display: block;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 9px;
            color: #263247;
        }

        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #d8dee8;
            border-radius: 7px;
            margin-bottom: 22px;
            background: white;
            color: #263247;
            outline: none;
            font-size: 13px;
        }

        select:focus {
            border-color: #d9b66f;
        }

        .criteria {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .field {
            background: #f7f8fb;
            padding: 20px;
            border-radius: 9px;
            border: 1px solid #edf0f5;
        }

        .field label {
            margin-bottom: 8px;
        }

        .field small {
            display: block;
            color: #718096;
            margin-bottom: 12px;
            font-size: 12px;
        }

        .field select {
            margin-bottom: 0;
        }

        /* BUTTONS */
        .actions {
            display: flex;
            gap: 12px;
            margin-top: 28px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-weight: bold;
            font-size: 13px;
            transition: .2s;
        }

        .save {
            background: #d9b66f;
            color: #17243b;
        }

        .save:hover {
            background: #c6a15a;
        }

        .back {
            background: #e8edf3;
            color: #17243b;
        }

        .back:hover {
            background: #dce3ec;
        }

        /* ERROR */
        .error {
            background: #fdeaea;
            color: #c0392b;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .error p {
            margin-bottom: 5px;
        }

        @media (max-width: 850px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
                padding: 20px;
            }

            .criteria {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .main {
                padding: 15px;
            }

            .topbar {
                align-items: flex-start;
                gap: 15px;
            }

            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">KARIER</div>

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

    <!-- MAIN CONTENT -->
    <main class="main">

        <div class="topbar">

            <div>
                <h1>Data Penilaian</h1>
                <p>Input penilaian kinerja karyawan Parfume Elkiddos</p>
            </div>

            <div class="admin">
                Administrator
            </div>

        </div>

        <section class="card">

            <h2>Form Penilaian</h2>

            @if ($errors->any())
                <div class="error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('penilaian.store') }}" method="POST">
                @csrf

                <label for="karyawan_id">
                    Pilih Karyawan
                </label>

                <select name="karyawan_id" id="karyawan_id" required>

                    <option value="">
                        -- Pilih Karyawan --
                    </option>

                    @foreach ($karyawans as $karyawan)

                        <option
                            value="{{ $karyawan->id }}"
                            {{ old('karyawan_id') == $karyawan->id ? 'selected' : '' }}
                        >
                            {{ $karyawan->kode_karyawan }} -
                            {{ $karyawan->nama_karyawan }}
                        </option>

                    @endforeach

                </select>

                <h3>Kriteria Penilaian</h3>

                <div class="criteria">

                    @foreach ($kriterias as $kriteria)

                        <div class="field">

                            <label>
                                {{ $kriteria->kode_kriteria }} -
                                {{ $kriteria->nama_kriteria }}
                            </label>

                            <small>
                                Bobot: {{ number_format($kriteria->bobot, 0) }}%
                            </small>

                            <select
                                name="nilai[{{ $kriteria->id }}]"
                                required
                            >

                                <option value="">
                                    Pilih Nilai
                                </option>

                                <option value="1"
                                    {{ old('nilai.'.$kriteria->id) == '1' ? 'selected' : '' }}>
                                    1 - Sangat Kurang
                                </option>

                                <option value="2"
                                    {{ old('nilai.'.$kriteria->id) == '2' ? 'selected' : '' }}>
                                    2 - Kurang
                                </option>

                                <option value="3"
                                    {{ old('nilai.'.$kriteria->id) == '3' ? 'selected' : '' }}>
                                    3 - Cukup
                                </option>

                                <option value="4"
                                    {{ old('nilai.'.$kriteria->id) == '4' ? 'selected' : '' }}>
                                    4 - Baik
                                </option>

                                <option value="5"
                                    {{ old('nilai.'.$kriteria->id) == '5' ? 'selected' : '' }}>
                                    5 - Sangat Baik
                                </option>

                            </select>

                        </div>

                    @endforeach

                </div>

                <div class="actions">

                    <button type="submit" class="btn save">
                        Simpan Penilaian
                    </button>

                    <a href="{{ route('penilaian.index') }}" class="btn back">
                        Kembali
                    </a>

                </div>

            </form>

        </section>

    </main>

</body>
</html>

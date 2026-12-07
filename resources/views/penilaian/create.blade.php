
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penilaian | KARIER</title>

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
            overflow-y: auto;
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

        .card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(0,0,0,.03);
            max-width: 1100px;
        }

        .card h2 {
            color: #17243b;
            margin-bottom: 10px;
            font-size: 21px;
        }

        .description {
            color: #8993a4;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 25px;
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

        .notice {
            background: #fff2df;
            color: #95621f;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.6;
        }

        /* Tombol hamburger */
        .mobile-menu-button {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1200;
            width: 42px;
            height: 42px;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 9px;
            background: #17243b;
            color: #d9b66f;
            font-size: 23px;
            cursor: pointer;
            box-shadow: 0 3px 10px rgba(0,0,0,.15);
        }

        /* Overlay sidebar */
        .sidebar-overlay {
            display: none;
        }

        @media (max-width: 850px) {

            .mobile-menu-button {
                display: flex;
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
                background: rgba(10, 18, 32, .48);
            }

            .main {
                margin-left: 0;
                padding: 75px 20px 25px;
                width: 100%;
            }

            .criteria {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .main {
                padding: 75px 15px 20px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }

            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<!-- Tombol Hamburger -->
<button
    type="button"
    class="mobile-menu-button"
    id="mobileMenuButton"
    aria-label="Buka menu navigasi"
    aria-expanded="false"
    aria-controls="sidebar"
>
    ☰
</button>

<!-- Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar" id="sidebar">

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

        @if(auth()->user()->isAdmin())
            <div class="menu-title">ADMINISTRASI</div>

            <a href="{{ route('users.index') }}">
                Manajemen Akun
            </a>
        @endif

    </div>

</aside>

<main class="main">

    <div class="topbar">

        <div>
            <h1>Tambah Penilaian</h1>
            <p>Input penilaian kinerja karyawan Parfume Elkiddos</p>
        </div>

        <div class="admin">
            <strong>{{ auth()->user()->name }}</strong>
            <span>{{ ucfirst(auth()->user()->role) }}</span>
        </div>

    </div>

    <section class="card">

        <h2>Form Penilaian</h2>

        <p class="description">
            Masukkan nilai kinerja karyawan berdasarkan seluruh kriteria
            yang telah ditentukan menggunakan skala penilaian 1 sampai 5.
        </p>

        @if($errors->any())
            <div class="error">
                <strong>Penilaian belum berhasil disimpan.</strong>

                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if($karyawans->isEmpty())
            <div class="notice">
                Belum ada data karyawan. Silakan tambahkan data karyawan
                terlebih dahulu sebelum melakukan penilaian.
            </div>
        @elseif($kriterias->isEmpty())
            <div class="notice">
                Belum ada kriteria penilaian. Silakan tambahkan kriteria
                terlebih dahulu sebelum melakukan penilaian.
            </div>
        @else

            <form action="{{ route('penilaian.store') }}" method="POST">

                @csrf

                <label for="karyawan_id">
                    Pilih Karyawan
                </label>

                <select name="karyawan_id" id="karyawan_id" required>

                    <option value="">
                        -- Pilih Karyawan --
                    </option>

                    @foreach($karyawans as $karyawan)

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

                    @foreach($kriterias as $kriteria)

                        <div class="field">

                            <label for="nilai_{{ $kriteria->id }}">
                                {{ $kriteria->kode_kriteria }} -
                                {{ $kriteria->nama_kriteria }}
                            </label>

                            <small>
                                Bobot:
                                {{ number_format((float) $kriteria->bobot, 2, ',', '.') }}%
                            </small>

                            <select
                                name="nilai[{{ $kriteria->id }}]"
                                id="nilai_{{ $kriteria->id }}"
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

            button.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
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


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tambah Akun | KARIER</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --navy: #17243b;
            --navy-light: #293b59;
            --gold: #d9b66f;
            --gold-light: #e4c47e;
            --white: #ffffff;
            --muted: #8993a4;
            --border: #edf0f5;
        }

        body {
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #f4f5f8;
            color: var(--navy);
        }

        /* SIDEBAR */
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
            display: flex;
            flex-direction: column;
            transition: transform .25s ease;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            color: var(--gold);
            padding: 5px 12px 0;
            margin-bottom: 8px;
        }

        .brand-desc {
            font-size: 10px;
            color: #aeb9ca;
            padding-left: 12px;
            line-height: 1.5;
            margin-bottom: 25px;
            text-transform: none;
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
            font-size: 13px;
        }

        .logout:hover {
            background: #263b54;
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 250px;
            padding: 35px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 25px;
            line-height: 1.3;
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
            white-space: nowrap;
        }

        .user-info strong {
            display: block;
            color: var(--navy);
            margin-bottom: 4px;
        }

        .user-info span {
            display: block;
            color: #b58a35;
            font-size: 11px;
            text-transform: uppercase;
            font-weight: bold;
        }

        /* FORM CARD */
        .card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(0,0,0,.03);
            max-width: 850px;
        }

        .card h2 {
            color: var(--navy);
            font-size: 19px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 24px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 9px;
            color: var(--navy);
        }

        input,
        select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #d7deea;
            border-radius: 8px;
            font-size: 13px;
            color: var(--navy);
            background: white;
            outline: none;
            font-family: Arial, sans-serif;
        }

        input:focus,
        select:focus {
            border-color: #d8ad5d;
        }

        .error-text {
            color: #c73535;
            font-size: 12px;
            margin-top: 6px;
        }

        .alert {
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            background: #fff0ef;
            color: #a63838;
            border-left: 4px solid #d66a6a;
        }

        .alert ul {
            margin: 8px 0 0 18px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 28px;
        }

        .btn {
            display: inline-block;
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .btn-save {
            background: var(--navy);
            color: var(--gold-light);
        }

        .btn-back {
            background: #e8edf4;
            color: var(--navy);
        }

        .btn:hover {
            opacity: .85;
        }

        /* MOBILE SIDEBAR */
        .mobile-menu-button {
            display: none;
        }

        .sidebar-overlay {
            display: none;
        }

        @media (max-width: 700px) {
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
                box-shadow: 0 3px 12px rgba(0,0,0,.18);
            }

            .sidebar {
                width: 250px;
                max-width: 82vw;
                transform: translateX(-105%);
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

            .topbar h1 {
                font-size: 21px;
            }

            .topbar p {
                font-size: 13px;
            }

            .user-info {
                align-self: flex-end;
                padding: 9px 13px;
            }

            .card {
                padding: 16px;
                border-radius: 12px;
            }

            .card h2 {
                font-size: 17px;
            }

            .form-actions {
                flex-wrap: wrap;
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
        aria-controls="sidebar">
    ☰
</button>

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

        <a href="{{ route('hasil.index') }}">Perhitungan SAW</a>

        @if(strtolower(trim((string) auth()->user()->role)) === 'admin')
            <div class="menu-title">ADMINISTRASI</div>
            <a href="{{ route('users.index') }}" class="active">
                Manajemen Akun
            </a>
        @endif

    </div>

    <div class="sidebar-bottom">
        <p>{{ auth()->user()->name }}</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout">
                Keluar dari Sistem
            </button>
        </form>
    </div>

</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Tambah Akun</h1>
            <p>Tambahkan akun pengguna dan atur hak akses sistem KARIER.</p>
        </div>

        <div class="user-info">
            <strong>{{ auth()->user()->name }}</strong>
            <span>{{ ucfirst(auth()->user()->role) }}</span>
        </div>
    </div>

    <section class="card">

        <h2>Form Tambah Pengguna</h2>

        <p class="subtitle">
            Masukkan informasi akun baru untuk memberikan akses ke sistem KARIER.
        </p>

        @if($errors->any())
            <div class="alert">
                <strong>Periksa kembali data yang dimasukkan.</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nama Pengguna</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama pengguna"
                    required
                >
                @error('name')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="contoh@email.com"
                    required
                >
                @error('email')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
                @error('password')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi password"
                    required
                >
            </div>

            <div class="form-group">
                <label for="role">Hak Akses</label>
                <select id="role" name="role" required>
                    <option value="">-- Pilih Hak Akses --</option>

                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>

                    <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>
                        User
                    </option>
                </select>

                @error('role')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-save">
                    Simpan Akun
                </button>

                <a href="{{ route('users.index') }}" class="btn btn-back">
                    Kembali
                </a>
            </div>

        </form>
    </section>

</main>

<script>
    const mobileMenuButton = document.getElementById('mobileMenuButton');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    function closeMobileMenu() {
        sidebar.classList.remove('open');
        sidebarOverlay.classList.remove('show');
        mobileMenuButton.setAttribute('aria-expanded', 'false');
    }

    mobileMenuButton.addEventListener('click', function () {
        const isOpen = sidebar.classList.toggle('open');
        sidebarOverlay.classList.toggle('show', isOpen);
        mobileMenuButton.setAttribute('aria-expanded', String(isOpen));
    });

    sidebarOverlay.addEventListener('click', closeMobileMenu);

    sidebar.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', closeMobileMenu);
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 700) {
            closeMobileMenu();
        }
    });
</script>

</body>
</html>

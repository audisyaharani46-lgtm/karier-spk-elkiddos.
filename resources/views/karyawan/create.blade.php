
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Karyawan | KARIER</title>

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
            font-size: 21px;
            font-weight: bold;
            margin-bottom: 45px;
            padding-left: 12px;
            color: #d9b66f;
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
        }

        .menu a.active,
        .menu a:hover {
            background: #293b59;
            color: #d9b66f;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
            min-height: 100vh;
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

        /* Profil admin */
        .admin {
            background: #fff;
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 13px;
            text-align: right;
            box-shadow: 0 3px 15px rgba(0, 0, 0, .03);
            color: #17243b;
            white-space: normal;
        }

        .admin strong {
            display: block;
            color: #17243b;
            margin-bottom: 4px;
            font-size: 13px;
            font-weight: 700;
        }

        .admin span {
            display: block;
            color: #b58a35;
            font-size: 11px;
            text-transform: uppercase;
            font-weight: bold;
            margin-top: 0;
        }

        .content {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.03);
            max-width: 950px;
        }

        .content-header {
            margin-bottom: 28px;
        }

        .content-header h2 {
            font-size: 20px;
        }

        .content-header p {
            color: #8993a4;
            font-size: 13px;
            margin-top: 8px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #dce1e9;
            border-radius: 8px;
            font-size: 13px;
            color: #263247;
            background: white;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #d9b66f;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .error {
            color: #d34c4c;
            font-size: 12px;
            margin-top: 6px;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 28px;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 8px;
            border: none;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-save {
            background: #17243b;
            color: white;
        }

        .btn-save:hover {
            background: #293b59;
        }

        .btn-back {
            background: #edf0f5;
            color: #263247;
        }

        .btn-back:hover {
            background: #dce1e9;
        }

        /* Tombol hamburger: hanya tampil di layar kecil */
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

        /* Lapisan gelap ketika sidebar dibuka */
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

            .topbar {
                align-items: flex-start;
            }

            .topbar h1 {
                font-size: 22px;
            }

            .admin {
                padding: 10px 13px;
                flex-shrink: 0;
            }

            .content {
                padding: 22px;
                width: 100%;
            }
        }

        @media (max-width: 480px) {

            .main {
                padding: 75px 14px 20px;
            }

            .topbar {
                gap: 10px;
            }

            .topbar h1 {
                font-size: 20px;
            }

            .topbar p {
                font-size: 12px;
                line-height: 1.5;
            }

            .admin {
                font-size: 12px;
                padding: 9px 11px;
            }

            .content {
                padding: 20px;
            }

            .actions {
                flex-wrap: wrap;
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

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">

        <div class="brand">KARIER</div>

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

        </div>

    </aside>

    <!-- Konten Utama -->
    <main class="main">

        <div class="topbar">
            <div>
                <h1>Data Karyawan</h1>
                <p>Tambahkan informasi karyawan Parfume Elkiddos</p>
            </div>

            <div class="admin">
                <strong>{{ auth()->user()->name }}</strong>
                <span>{{ ucfirst(auth()->user()->role) }}</span>
            </div>
        </div>

        <section class="content">

            <div class="content-header">
                <h2>Tambah Karyawan</h2>
                <p>
                    Masukkan informasi karyawan baru ke dalam sistem KARIER.
                </p>
            </div>

            <form action="{{ route('karyawan.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Kode Karyawan</label>
                    <input
                        type="text"
                        name="kode_karyawan"
                        value="{{ old('kode_karyawan') }}"
                        placeholder="Contoh: KRY001"
                        required
                    >
                    @error('kode_karyawan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Nama Karyawan</label>
                    <input
                        type="text"
                        name="nama_karyawan"
                        value="{{ old('nama_karyawan') }}"
                        placeholder="Masukkan nama karyawan"
                        required
                    >
                    @error('nama_karyawan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Jabatan</label>
                    <input
                        type="text"
                        name="jabatan"
                        value="{{ old('jabatan') }}"
                        placeholder="Contoh: Staff Penjualan"
                        required
                    >
                    @error('jabatan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input
                        type="text"
                        name="no_telepon"
                        value="{{ old('no_telepon') }}"
                        placeholder="Masukkan nomor telepon"
                    >
                    @error('no_telepon')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea
                        name="alamat"
                        placeholder="Masukkan alamat karyawan"
                    >{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-save">
                        Simpan Data
                    </button>

                    <a href="{{ route('karyawan.index') }}" class="btn btn-back">
                        Kembali
                    </a>
                </div>

            </form>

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

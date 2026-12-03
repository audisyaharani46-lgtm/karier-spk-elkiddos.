
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Akun | KARIER</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f4f8;
            color: #17243a;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #17243a;
            padding: 30px 22px;
            color: white;
        }

        .brand {
            color: #dfb96d;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .brand-desc {
            font-size: 10px;
            line-height: 1.6;
            color: #c4cede;
            letter-spacing: 1px;
        }

        .menu-title {
            margin-top: 45px;
            margin-bottom: 18px;
            font-size: 11px;
            color: #9caec7;
            letter-spacing: 1.5px;
        }

        .menu a {
            display: block;
            padding: 13px 14px;
            margin-bottom: 8px;
            color: #edf1f7;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
        }

        .menu a.active,
        .menu a:hover {
            background: #2a3d5c;
            color: #e5bd70;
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
            font-size: 27px;
        }

        .user-info {
            background: white;
            padding: 13px 20px;
            border-radius: 12px;
            text-align: center;
            font-size: 13px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .user-info span {
            display: block;
            margin-top: 5px;
            color: #c2933d;
            font-size: 11px;
            text-transform: uppercase;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,.04);
            max-width: 850px;
        }

        .card h2 {
            font-size: 20px;
            margin-bottom: 7px;
        }

        .subtitle {
            color: #8290a5;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        input, select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #d7deea;
            border-radius: 8px;
            font-size: 13px;
            color: #17243a;
            background: white;
            outline: none;
        }

        input:focus, select:focus {
            border-color: #d8ad5d;
        }

        .help-text {
            color: #8290a5;
            font-size: 11px;
            margin-top: 7px;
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
            background: #fde9e9;
            color: #b52d2d;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 28px;
        }

        .btn {
            display: inline-block;
            padding: 12px 19px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
        }

        .btn-save {
            background: #d9b36a;
            color: #17243a;
            font-weight: bold;
        }

        .btn-back {
            background: #e8edf5;
            color: #17243a;
        }

        .btn:hover {
            opacity: .85;
        }

        @media (max-width: 800px) {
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
    <div class="brand">KARIER</div>
    <div class="brand-desc">
        KELOLA ANALISIS RANKING DAN<br>
        INDIKATOR EVALUASI KARYAWAN
    </div>

    <div class="menu-title">MENU UTAMA</div>

    <nav class="menu">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('karyawan.index') }}">Data Karyawan</a>
        <a href="{{ route('kriteria.index') }}">Data Kriteria</a>
        <a href="{{ route('penilaian.index') }}">Data Penilaian</a>
        <a href="{{ route('hasil.index') }}">Perhitungan SAW</a>
        <a href="{{ route('users.index') }}" class="active">Manajemen Akun</a>
    </nav>
</aside>

<main class="main">

    <div class="topbar">
        <h1>Edit Akun</h1>

        <div class="user-info">
            <strong>{{ auth()->user()->name }}</strong>
            <span>{{ ucfirst(auth()->user()->role) }}</span>
        </div>
    </div>

    <section class="card">
        <h2>Form Edit Pengguna</h2>
        <p class="subtitle">
            Perbarui informasi akun pengguna sistem KARIER.
        </p>

        @if($errors->any())
            <div class="alert">
                <strong>Periksa kembali data yang dimasukkan.</strong>
                <ul style="margin: 8px 0 0 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Pengguna</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name) }}"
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
                    value="{{ old('email', $user->email) }}"
                    placeholder="contoh@email.com"
                    required
                >
                @error('email')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="role">Hak Akses</label>
                <select id="role" name="role" required>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>
                    <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>
                        User
                    </option>
                </select>
                @error('role')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password Baru</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Kosongkan jika tidak ingin mengganti password"
                >
                <p class="help-text">
                    Isi hanya jika ingin mengganti password akun.
                </p>
                @error('password')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi password baru"
                >
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-save">
                    Simpan Perubahan
                </button>

                <a href="{{ route('users.index') }}" class="btn btn-back">
                    Kembali
                </a>
            </div>
        </form>
    </section>

</main>

</body>
</html>

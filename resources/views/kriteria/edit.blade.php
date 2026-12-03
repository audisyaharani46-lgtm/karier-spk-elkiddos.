
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kriteria | KARIER</title>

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
        }

        .brand-desc {
            font-size: 10px;
            color: #aeb9ca;
            padding-left: 12px;
            line-height: 1.5;
            margin-top: 8px;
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

        .menu a:hover,
        .menu a.active {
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
            padding: 28px;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(0,0,0,.03);
            max-width: 850px;
        }

        .content h2 {
            font-size: 19px;
            margin-bottom: 8px;
        }

        .description {
            color: #8993a4;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dce1e9;
            border-radius: 8px;
            font-size: 13px;
            color: #17243b;
            background: white;
            outline: none;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #c2933d;
        }

        .form-group input:disabled {
            background: #f1f3f6;
            color: #8993a4;
        }

        .hint {
            display: block;
            color: #8993a4;
            font-size: 11px;
            margin-top: 8px;
            line-height: 1.5;
        }

        .error {
            color: #c73535;
            font-size: 12px;
            margin-top: 7px;
        }

        .alert {
            background: #fde9e9;
            color: #b52d2d;
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 12px 18px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
            transition: .2s;
        }

        .btn-save {
            background: #17243b;
            color: white;
        }

        .btn-back {
            background: #e8edf5;
            color: #17243b;
        }

        .btn:hover {
            opacity: .85;
        }

        @media(max-width: 850px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
                padding: 20px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }
        }

        @media(max-width: 600px) {
            .main {
                padding: 15px;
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

        <a href="{{ route('dashboard') }}">
            Dashboard
        </a>

        <a href="{{ route('karyawan.index') }}">
            Data Karyawan
        </a>

        <a href="{{ route('kriteria.index') }}" class="active">
            Data Kriteria
        </a>

        <a href="{{ route('penilaian.index') }}">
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
            <h1>Edit Kriteria</h1>
            <p>Perbarui informasi kriteria penilaian karyawan</p>
        </div>

        <div class="admin">
            <strong>{{ auth()->user()->name }}</strong>
            <span>{{ ucfirst(auth()->user()->role) }}</span>
        </div>

    </div>

    <section class="content">

        <h2>Form Edit Kriteria</h2>

        <p class="description">
            Perbarui nama, bobot, atau jenis atribut kriteria
            yang digunakan dalam metode Simple Additive Weighting (SAW).
        </p>

        @if($errors->any())
            <div class="alert">
                <strong>Data belum berhasil diperbarui.</strong>

                <ul style="margin: 8px 0 0 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('kriteria.update', $kriteria->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">

                <label>Kode Kriteria</label>

                <input
                    type="text"
                    value="{{ $kriteria->kode_kriteria }}"
                    disabled
                >

                <span class="hint">
                    Kode kriteria dibuat otomatis oleh sistem dan tidak dapat diubah.
                </span>

            </div>

            <div class="form-group">

                <label for="nama_kriteria">Nama Kriteria</label>

                <input
                    type="text"
                    id="nama_kriteria"
                    name="nama_kriteria"
                    value="{{ old('nama_kriteria', $kriteria->nama_kriteria) }}"
                    required
                >

                @error('nama_kriteria')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <div class="form-group">

                <label for="bobot">Bobot Kriteria (%)</label>

                <input
                    type="number"
                    id="bobot"
                    name="bobot"
                    value="{{ old('bobot', $kriteria->bobot) }}"
                    min="0"
                    max="100"
                    step="0.01"
                    required
                >

                <span class="hint">
                    Total bobot seluruh kriteria harus tepat 100%
                    agar perhitungan SAW dapat dilakukan.
                </span>

                @error('bobot')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <div class="form-group">

                <label for="atribut">Jenis Atribut</label>

                <select id="atribut" name="atribut" required>

                    <option
                        value="benefit"
                        {{ old('atribut', $kriteria->atribut) == 'benefit' ? 'selected' : '' }}
                    >
                        Benefit (Semakin besar semakin baik)
                    </option>

                    <option
                        value="cost"
                        {{ old('atribut', $kriteria->atribut) == 'cost' ? 'selected' : '' }}
                    >
                        Cost (Semakin kecil semakin baik)
                    </option>

                </select>

                @error('atribut')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <div class="buttons">

                <button type="submit" class="btn btn-save">
                    Simpan Perubahan
                </button>

                <a href="{{ route('kriteria.index') }}" class="btn btn-back">
                    Kembali
                </a>

            </div>

        </form>

    </section>

</main>

</body>
</html>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Karyawan | KARIER</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f5f8;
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
            transition: 0.2s;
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

        /* FORM */
        .content {
            max-width: 850px;
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.03);
        }

        .content h2 {
            color: #17243b;
            font-size: 21px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #8993a4;
            font-size: 13px;
            margin-bottom: 28px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 13px;
            font-weight: bold;
            color: #263247;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #d8dee8;
            border-radius: 8px;
            font-size: 13px;
            color: #263247;
            outline: none;
            background: white;
        }

        input:focus,
        textarea:focus {
            border-color: #d9b66f;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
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
            border-radius: 8px;
            border: none;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn-save {
            background: #d9b66f;
            color: #17243b;
        }

        .btn-save:hover {
            background: #c6a15a;
        }

        .btn-back {
            background: #e8edf3;
            color: #263247;
        }

        .btn-back:hover {
            background: #dce3ec;
        }

        /* VALIDATION */
        .error {
            color: #d34c4c;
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

        .error-box p {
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
        }

        @media (max-width: 600px) {
            .main {
                padding: 15px;
            }

            .topbar {
                align-items: flex-start;
                gap: 15px;
            }

            .content {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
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

    <!-- MAIN CONTENT -->
    <main class="main">

        <div class="topbar">

            <div>
                <h1>Data Karyawan</h1>
                <p>Perbarui informasi karyawan Parfume Elkiddos</p>
            </div>

            <div class="admin">
                Administrator
            </div>

        </div>

        <section class="content">

            <h2>Edit Karyawan</h2>

            <p class="subtitle">
                Perbarui informasi karyawan yang terdaftar dalam sistem KARIER.
            </p>

            @if ($errors->any())
                <div class="error-box">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('karyawan.update', $karyawan->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="form-group">

                    <label for="kode_karyawan">
                        Kode Karyawan
                    </label>

                    <input
                        type="text"
                        id="kode_karyawan"
                        name="kode_karyawan"
                        value="{{ old('kode_karyawan', $karyawan->kode_karyawan) }}"
                        required
                    >

                    @error('kode_karyawan')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="nama_karyawan">
                        Nama Karyawan
                    </label>

                    <input
                        type="text"
                        id="nama_karyawan"
                        name="nama_karyawan"
                        value="{{ old('nama_karyawan', $karyawan->nama_karyawan) }}"
                        required
                    >

                    @error('nama_karyawan')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="jabatan">
                        Jabatan
                    </label>

                    <input
                        type="text"
                        id="jabatan"
                        name="jabatan"
                        value="{{ old('jabatan', $karyawan->jabatan) }}"
                        required
                    >

                    @error('jabatan')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="no_telepon">
                        Nomor Telepon
                    </label>

                    <input
                        type="text"
                        id="no_telepon"
                        name="no_telepon"
                        value="{{ old('no_telepon', $karyawan->no_telepon) }}"
                    >

                    @error('no_telepon')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="alamat">
                        Alamat
                    </label>

                    <textarea
                        id="alamat"
                        name="alamat"
                    >{{ old('alamat', $karyawan->alamat) }}</textarea>

                    @error('alamat')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

                <div class="actions">

                    <button type="submit" class="btn btn-save">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('karyawan.index') }}"
                       class="btn btn-back">
                        Kembali
                    </a>

                </div>

            </form>

        </section>

    </main>

</body>
</html>

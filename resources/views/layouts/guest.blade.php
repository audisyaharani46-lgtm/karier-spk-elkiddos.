
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'KARIER') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Figtree', sans-serif;
            background: #17243b;
            color: #17243b;
        }

        .guest-wrapper {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 35px 20px;
            background:
                radial-gradient(circle at top right, rgba(217, 182, 111, .12), transparent 35%),
                linear-gradient(135deg, #17243b, #101a2c);
        }

        .guest-container {
            width: 100%;
            max-width: 440px;
        }

        .brand-section {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand {
            color: #d9b66f;
            font-size: 36px;
            font-weight: 700;
            letter-spacing: 3px;
        }

        .brand-description {
            color: #cbd4e2;
            font-size: 12px;
            line-height: 1.7;
            margin-top: 8px;
        }

        .guest-card {
            background: #ffffff;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 15px 45px rgba(0, 0, 0, .2);
        }

        .guest-card h2 {
            color: #17243b;
            font-size: 22px;
            font-weight: 700;
            margin: 0 0 8px;
        }

        .guest-card .subtitle {
            color: #8993a4;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .guest-card label {
            color: #17243b;
            font-size: 13px;
            font-weight: 600;
        }

        .guest-card input[type="email"],
        .guest-card input[type="text"],
        .guest-card input[type="password"] {
            width: 100%;
            margin-top: 7px;
            padding: 12px 13px;
            border: 1px solid #d5dce8;
            border-radius: 7px;
            font-size: 13px;
            color: #17243b;
            background: #ffffff;
        }

        .guest-card input:focus {
            outline: none;
            border-color: #d9b66f;
            box-shadow: 0 0 0 2px rgba(217, 182, 111, .15);
        }

        .guest-card input[type="checkbox"] {
            accent-color: #17243b;
        }

        .guest-card button[type="submit"] {
            background: #d9b66f;
            color: #17243b;
            border: none;
            border-radius: 7px;
            padding: 11px 22px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .guest-card button[type="submit"]:hover {
            background: #c9a456;
        }

        .guest-card a {
            color: #9b7939;
            font-size: 12px;
        }

        .guest-card a:hover {
            color: #17243b;
        }

        .guest-footer {
            text-align: center;
            color: #aeb9ca;
            font-size: 11px;
            margin-top: 25px;
        }

        @media(max-width: 480px) {
            .guest-card {
                padding: 25px 20px;
            }

            .brand {
                font-size: 31px;
            }
        }
    </style>
</head>

<body>

    <div class="guest-wrapper">

        <div class="guest-container">

            <div class="brand-section">

                <a href="{{ route('login') }}" style="text-decoration: none;">
                    <div class="brand">KARIER</div>
                </a>

                <div class="brand-description">
                    Kelola Analisis Ranking dan<br>
                    Indikator Evaluasi Karyawan
                </div>

            </div>

            <div class="guest-card">

                {{ $slot }}

            </div>

            <div class="guest-footer">
                &copy; {{ date('Y') }} KARIER - Sistem Pendukung Keputusan
            </div>

        </div>

    </div>

</body>
</html>

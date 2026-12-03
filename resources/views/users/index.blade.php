<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Akun | KARIER</title>

    <style>
* {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f5f8;
            color: #202b3c;
        }

        :root {
            --navy: #14243a;
            --navy-light: #203752;
            --gold: #c6a45c;
            --gold-light: #e5d4a9;
            --white: #ffffff;
            --muted: #7d8795;
            --border: #e8eaf0;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--navy);
            color: white;
            padding: 28px 20px;
            display: flex;
            flex-direction: column;
        }

        /* BRAND KARIER */
.brand {
    font-size: 25px;
    font-weight: bold;
    color: #d9b66f;
    padding-left: 12px;
    margin-bottom: 8px;
    letter-spacing: 0;
}

.brand-desc {
    font-size: 10px;
    color: #aeb9ca;
    padding-left: 12px;
    line-height: 1.5;
    letter-spacing: 0;
    margin-bottom: 40px;
}

        .menu-title {
            color: #8795a8;
            font-size: 10px;
            letter-spacing: 1.5px;
            margin: 30px 12px 12px;
        }

        .menu a {
            display: block;
            color: #dce2eb;
            text-decoration: none;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 7px;
            font-size: 13px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: var(--navy-light);
            color: var(--gold-light);
        }

        .menu a.active {
            border-left: 3px solid var(--gold);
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
        }

        .logout:hover {
            background: #263b54;
        }

        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        .topbar {
            height: 75px;
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 38px;
        }

        .topbar h2 {
            font-size: 17px;
            color: var(--navy);
        }

        .user-info {
            font-size: 13px;
            color: #566274;
        }

        .content {
            padding: 35px 38px;
        }

        .welcome {
            background: linear-gradient(120deg, #14243a, #29435e);
            border-radius: 12px;
            padding: 32px;
            color: white;
            position: relative;
            overflow: hidden;
            margin-bottom: 28px;
        }

        .welcome::after {
            content: "K";
            position: absolute;
            right: 35px;
            top: -35px;
            font-size: 190px;
            font-weight: bold;
            color: rgba(255,255,255,.04);
        }

        .welcome small {
            color: var(--gold-light);
            letter-spacing: 2px;
            font-size: 10px;
        }

        .welcome h1 {
            font-size: 25px;
            margin: 12px 0 9px;
        }

        .welcome p {
            color: #d2d9e2;
            font-size: 13px;
            line-height: 1.7;
            max-width: 600px;
        }

        .section-title {
            font-size: 16px;
            color: var(--navy);
            margin-bottom: 17px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border: 1px solid var(--border);
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(20,36,58,.03);
        }

        .stat-card .label {
            color: var(--muted);
            font-size: 12px;
        }

        .stat-card .number {
            font-size: 30px;
            font-weight: 700;
            color: var(--navy);
            margin-top: 12px;
        }

        .stat-card .accent {
            width: 35px;
            height: 3px;
            background: var(--gold);
            margin-top: 12px;
        }

        .grid-bottom {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 20px;
        }

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 23px;
            min-width: 0;
        }

        .panel h3 {
            color: var(--navy);
            font-size: 15px;
            margin-bottom: 18px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            text-align: left;
        }

        th {
            background: #f5f6f8;
            color: #657184;
            font-weight: 600;
            padding: 12px 10px;
        }

        td {
            padding: 13px 10px;
            border-bottom: 1px solid var(--border);
            color: #465365;
        }

        .rank {
            color: var(--gold);
            font-weight: bold;
        }

        .score {
            font-weight: 700;
            color: var(--navy);
        }

        .quick-link {
            display: block;
            padding: 15px;
            border: 1px solid var(--border);
            border-radius: 7px;
            margin-bottom: 10px;
            text-decoration: none;
            color: var(--navy);
            font-size: 13px;
            transition: .2s;
        }

        .quick-link:hover {
            border-color: var(--gold);
            background: #fcfaf5;
        }

        .quick-link span {
            display: block;
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        .weight-status {
            padding: 12px 14px;
            border-radius: 7px;
            font-size: 12px;
            margin-bottom: 16px;
            line-height: 1.6;
        }

        .valid {
            background: #edf7f0;
            color: #267346;
        }

        .invalid {
            background: #fff3ed;
            color: #a64b27;
        }

        .footer {
            text-align: center;
            color: #9aa2ad;
            font-size: 11px;
            padding: 30px 0 10px;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .grid-bottom {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }

            .sidebar-bottom {
                margin-top: 20px;
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                padding: 0 18px;
            }

            .content {
                padding: 22px 16px;
            }

            .welcome {
                padding: 23px;
            }

            .welcome h1 {
                font-size: 21px;
            }
        }
    
/* KARIER SHARED DESIGN — aligned to Perhitungan SAW */
*{box-sizing:border-box}
html,body{min-height:100%;}
body{margin:0!important;background:#f4f5f8!important;color:#17243b!important;font-family:Arial,sans-serif!important}
.sidebar{position:fixed!important;top:0!important;left:0!important;width:250px!important;height:100vh!important;background:#17243b!important;padding:28px 18px!important;color:#fff!important;z-index:1000!important;overflow-y:auto!important;transition:transform .25s ease!important}
.brand,.brand h1{font-size:25px!important;font-weight:bold!important;letter-spacing:0!important;color:#d9b66f!important;padding-left:12px!important;margin:0 0 8px!important}
.brand p,.brand-desc{font-size:10px!important;color:#aeb9ca!important;padding-left:12px!important;line-height:1.5!important;letter-spacing:0!important;margin:0 0 40px!important}
.brand {padding: 5px 12px 0 !important;border-bottom: none !important;margin: 0 !important;}
.brand-desc {padding-left: 12px !important;margin: 0 0 25px !important;line-height: 1.5 !important;}
.menu-title{color:#8d9bb1!important;font-size:11px!important;margin:25px 12px 12px!important;letter-spacing:1px!important}
.menu a{display:block!important;text-decoration:none!important;color:#cbd4e2!important;padding:13px 14px!important;border-radius:8px!important;margin-bottom:7px!important;font-size:14px!important;border:0!important;transition:.2s!important}
.menu a.active,.menu a:hover{background:#293b59!important;color:#e4c47e!important}
.main{margin-left:250px!important;padding:35px!important;min-width:0!important;min-height:100vh!important;width:auto!important}
.topbar{display:flex!important;justify-content:space-between!important;align-items:center!important;gap:15px!important;margin:0 0 30px!important;padding:0!important;height:auto!important;background:transparent!important;border:0!important;box-shadow:none!important}
.topbar h1,.topbar h2{font-size:25px!important;line-height:1.3!important;font-weight:bold!important;color:#17243b!important;margin:0!important}
.topbar p{color:#8993a4!important;margin-top:7px!important;font-size:14px!important;line-height:1.5!important}
.user-info,.admin{background:#fff!important;padding:12px 18px!important;border-radius:10px!important;font-size:13px!important;text-align:right!important;box-shadow:0 3px 15px rgba(0,0,0,.03)!important;color:#17243b!important;white-space:normal!important}
.user-info strong,.admin strong{display:block!important;color:#17243b!important;margin-bottom:4px!important}
.user-info span,.admin span{display:block!important;color:#b58a35!important;font-size:11px!important;text-transform:uppercase!important;font-weight:bold!important;margin-top:0!important}
.content,.card,.panel{background:#fff!important;padding:25px!important;border-radius:14px!important;box-shadow:0 3px 15px rgba(0,0,0,.03)!important;margin:0 0 25px!important;border:0!important;min-width:0!important}
.content h2,.card h2,.panel h2{color:#17243b!important;font-size:19px!important;margin:0 0 10px!important}
.content-header{display:flex!important;justify-content:space-between!important;align-items:center!important;gap:15px!important;margin:0 0 20px!important}
.content-header h2{font-size:19px!important;margin:0 0 8px!important}
.content-header p,.description{color:#8993a4!important;font-size:13px!important;line-height:1.6!important;margin:0 0 20px!important}
.welcome{background:linear-gradient(120deg,#17243b,#293b59)!important;color:#fff!important;padding:25px!important;border-radius:12px!important;margin:0 0 25px!important}
.welcome small{color:#e4c47e!important;font-size:10px!important;letter-spacing:1px!important}
.welcome h1{color:#fff!important;font-size:23px!important;margin:8px 0!important}
.welcome p{color:#e2e8f0!important;font-size:13px!important;line-height:1.7!important;margin:0!important}
.section-title{font-size:19px!important;color:#17243b!important;margin:0 0 16px!important}
.stats,.grid-bottom{gap:16px!important}
.stat-card,.stat,.stat-box{background:#fff!important;border:1px solid #edf0f5!important;border-radius:12px!important;padding:20px!important;box-shadow:0 3px 15px rgba(0,0,0,.03)!important}
.label,.stat-card .label{color:#8993a4!important;font-size:12px!important}
.number,.stat-card .number{color:#17243b!important;font-size:28px!important;font-weight:bold!important}
.table-wrapper,.table-wrap{width:100%!important;overflow-x:auto!important;-webkit-overflow-scrolling:touch!important}
table{width:100%!important;border-collapse:collapse!important;min-width:600px!important;background:#fff!important}
th{background:#17243b!important;color:#e4c47e!important;padding:14px 12px!important;font-size:12px!important;text-align:left!important;white-space:nowrap!important}
td{padding:14px 12px!important;border-bottom:1px solid #edf0f5!important;font-size:13px!important;color:#17243b!important}
tbody tr:hover{background:#faf8f2!important}
.btn-add,.btn,.btn-save,.btn-primary,.btn-submit{display:inline-block!important;background:#17243b!important;color:#e4c47e!important;padding:12px 18px!important;border:0!important;border-radius:8px!important;text-decoration:none!important;font-size:13px!important;font-weight:bold!important;cursor:pointer!important;white-space:nowrap}
.btn-add:hover,.btn:hover,.btn-save:hover,.btn-primary:hover,.btn-submit:hover{background:#293b59!important;color:#e4c47e!important}
.btn-edit{background:#e8edf4!important;color:#17243b!important;border:0!important;border-radius:6px!important;padding:8px 12px!important}
.btn-delete{background:#fde8e7!important;color:#b83232!important;border:0!important;border-radius:6px!important;padding:8px 12px!important}
.success{background:#f0f8f2!important;border-left:4px solid #4d9b65!important;color:#356b45!important;padding:15px!important;border-radius:7px!important;font-size:13px!important;margin-bottom:20px!important}
.error,.alert.error{background:#fff2f2!important;border-left:4px solid #dc5555!important;color:#7f3030!important;padding:15px!important;border-radius:7px!important;font-size:13px!important;margin-bottom:20px!important}
.empty{text-align:center!important;padding:30px!important;color:#8993a4!important}
.mobile-header,.mobile-menu-button{display:none!important}
.sidebar-overlay,.overlay{display:none}
@media(max-width:700px){
 .mobile-menu-button,.menu-toggle{display:flex!important;position:fixed!important;top:12px!important;left:12px!important;z-index:1200!important;width:42px!important;height:42px!important;align-items:center!important;justify-content:center!important;border:0!important;border-radius:9px!important;background:#17243b!important;color:#e4c47e!important;font-size:23px!important;cursor:pointer!important;padding:0!important;box-shadow:0 3px 12px rgba(0,0,0,.18)!important}
 .mobile-header{display:none!important}
 .sidebar{width:250px!important;max-width:82vw!important;transform:translateX(-105%)!important;padding:28px 18px!important}
 .sidebar.open,.sidebar.show{transform:translateX(0)!important}
 .sidebar-overlay.show,.overlay.show{display:block!important;position:fixed!important;inset:0!important;z-index:900!important;background:rgba(10,18,32,.48)!important}
 .main{margin-left:0!important;padding:70px 14px 20px!important;width:100%!important}
 .topbar{align-items:flex-start!important;flex-direction:column!important;gap:12px!important;margin-bottom:20px!important}
 .topbar h1,.topbar h2{font-size:21px!important}
 .topbar p{font-size:13px!important}
 .user-info,.admin{align-self:flex-end!important;padding:9px 13px!important}
 .content,.card,.panel{padding:16px!important;border-radius:12px!important;margin-bottom:16px!important}
 .content h2,.card h2,.panel h2{font-size:17px!important}
 .content-header{align-items:flex-start!important;flex-direction:column!important;margin-bottom:18px!important}
 .content-header p,.description{font-size:12px!important}
 .btn-add{width:100%!important;text-align:center!important}
 .table-wrapper,.table-wrap{overflow-x:auto!important}
 table{min-width:600px!important}
 .welcome{padding:20px!important}
 .welcome h1{font-size:20px!important}
 .stats{grid-template-columns:1fr!important}
 .grid-bottom{grid-template-columns:1fr!important}
}


/* Manajemen Akun: komponen halaman mengikuti sistem desain Dashboard */
.card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 25px;
    box-shadow: 0 3px 12px rgba(20,36,58,.03);
}
.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
    margin-bottom: 22px;
}
.card-header h2 {
    color: var(--navy);
    font-size: 19px;
    margin-bottom: 7px;
}
.subtitle {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.6;
}
.btn {
    display: inline-block;
    border: 0;
    border-radius: 7px;
    padding: 9px 13px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    white-space: nowrap;
}
.btn-add {
    background: var(--navy);
    color: var(--gold-light);
    padding: 12px 17px;
}
.btn-add:hover { background: var(--navy-light); }
.btn-edit {
    background: #e8edf4;
    color: var(--navy);
}
.btn-delete {
    background: #fde8e7;
    color: #b83232;
}
.table-wrap {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}
thead th {
    background: var(--navy);
    color: var(--gold-light);
    padding: 14px 12px;
    text-align: left;
    font-size: 12px;
    font-weight: 600;
}
tbody td {
    padding: 14px 12px;
    border-bottom: 1px solid var(--border);
    color: #263448;
    font-size: 13px;
    vertical-align: middle;
}
tbody tr:last-child td { border-bottom: 0; }
.role {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
}
.role-admin {
    background: #fff1d5;
    color: #956719;
}
.role-user {
    background: #e8edf5;
    color: #43546e;
}
.actions {
    display: flex;
    align-items: center;
    gap: 7px;
    white-space: nowrap;
}
.actions form { margin: 0; }
.alert {
    padding: 12px 15px;
    border-radius: 7px;
    margin-bottom: 16px;
    font-size: 13px;
}
.alert.success {
    background: #eaf6ee;
    color: #28734a;
    border-left: 4px solid #54a477;
}
.alert.error {
    background: #fff0ef;
    color: #a63838;
    border-left: 4px solid #d66a6a;
}
.empty {
    text-align: center;
    padding: 28px;
    color: var(--muted);
}
@media (max-width: 700px) {
    .card { padding: 16px; }
    .card-header {
        align-items: flex-start;
        flex-direction: column;
        gap: 12px;
    }
    .btn-add { width: 100%; text-align: center; }
}

</style>
</head>
<body>
<button type="button" class="mobile-menu-button" id="mobileMenuButton"
        aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="sidebar">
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
            <a href="{{ route('users.index') }}" class="active">Manajemen Akun</a>
        @endif

    </div>

    <div class="sidebar-bottom">
        <p>{{ auth()->user()->name }}</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout">Keluar dari Sistem</button>
        </form>
    </div>
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Manajemen Akun</h1>
            <p>Kelola akun pengguna dan hak akses pada sistem KARIER.</p>
        </div>

        <div class="user-info">
            <strong>{{ auth()->user()->name }}</strong>
            <span>{{ ucfirst(auth()->user()->role) }}</span>
        </div>
    </div>

    <section class="card">

        <div class="card-header">
            <div>
                <h2>Daftar Pengguna Sistem</h2>
                <p class="subtitle">
                    Daftar akun Admin dan User yang terdaftar dalam sistem KARIER.
                </p>
            </div>

            <a href="{{ route('users.create') }}" class="btn btn-add">
                + Tambah Akun
            </a>
        </div>

        @if(session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert error">
                {{ session('error') }}
            </div>
        @endif

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pengguna</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>{{ $user->name }}</strong>
                            </td>

                            <td>{{ $user->email }}</td>

                            <td>
                                <span class="role {{ $user->role === 'admin' ? 'role-admin' : 'role-user' }}">
                                    {{ $user->role }}
                                </span>
                            </td>

                            <td>
                                <div class="actions">
                                    <a href="{{ route('users.edit', $user->id) }}"
                                       class="btn btn-edit">
                                        Edit
                                    </a>

                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('users.destroy', $user->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-delete">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="subtitle">Akun aktif</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada akun pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    
        </div>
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

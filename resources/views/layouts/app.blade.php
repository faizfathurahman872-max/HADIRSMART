<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HADIRSMART - Sistem Informasi Kehadiran Siswa')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --emerald-900: #18181B;
            --emerald-800: #27272A;
            --emerald-700: #B91C1C;
            --emerald-600: #DC2626;
            --emerald-500: #DC2626;
            --emerald-100: #FEE2E2;
            --emerald-50: #FEF2F2;
            --bg-body: #F4F4F5;
            --bg-card: #ffffff;
            --text-main: #18181B;
            --text-muted: #3F3F46;
            --border-color: #E4E4E7;
            --sidebar-w: 260px;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: var(--bg-body); color: var(--text-main); font-size: 14px; }
        .wrapper { display: flex; min-height: 100vh; }
        .sidebar {
            width: var(--sidebar-w);
            background: linear-gradient(180deg, var(--emerald-900) 0%, var(--emerald-800) 100%);
            color: #fff;
            position: fixed;
            inset: 0 auto 0 0;
            display: flex;
            flex-direction: column;
            z-index: 50;
            transition: transform .25s ease;
        }
        .sidebar-brand {
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }
        .brand-icon {
            width: 40px; height: 40px; border-radius: 10px;
            background: var(--emerald-500);
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
        }
        .brand-text h2 { font-size: 17px; font-weight: 800; letter-spacing: .5px; }
        .brand-text span { font-size: 11px; color: #FEE2E2; }
        .nav-menu { padding: 18px 12px; flex: 1; }
        .nav-section { font-size: 11px; font-weight: 700; color: #A1A1AA; letter-spacing: .8px; margin: 14px 10px 6px; }
        .nav-section:first-child { margin-top: 0; }
        .nav-link {
            display: flex; align-items: center; gap: 11px;
            padding: 10px 14px; margin-bottom: 4px;
            color: #E4E4E7; text-decoration: none; border-radius: 9px; font-weight: 500;
            transition: .2s;
        }
        .nav-link:hover { background: rgba(255,255,255,.1); color: #fff; }
        .nav-link.active { background: var(--emerald-500); color: #fff; font-weight: 600; box-shadow: 0 4px 12px rgba(220,38,38,.35); }
        .sidebar-footer { padding: 14px 18px; border-top: 1px solid rgba(255,255,255,.12); font-size: 12px; color: #A1A1AA; }

        .main { margin-left: var(--sidebar-w); flex: 1; padding: 22px 28px; max-width: calc(100vw - var(--sidebar-w)); }
        .topbar {
            background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px;
            padding: 15px 22px; margin-bottom: 22px;
            display: flex; justify-content: space-between; align-items: center; gap: 12px;
        }
        .topbar-left { display: flex; align-items: center; gap: 12px; }
        .btn-toggle-nav { display: none; width: 36px; height: 36px; border-radius: 8px; border: 1px solid var(--emerald-100); background: var(--emerald-50); color: var(--emerald-700); cursor: pointer; }
        .topbar h1 { font-size: 19px; font-weight: 700; color: var(--emerald-900); }
        .topbar p { font-size: 12.5px; color: var(--text-muted); }
        .date-pill { background: var(--emerald-50); color: var(--emerald-700); border: 1px solid var(--emerald-100); padding: 7px 13px; border-radius: 8px; font-weight: 600; font-size: 12.5px; }

        .alert { padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; font-weight: 500; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 22px; }
        .stat-card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 18px; display: flex; align-items: center; gap: 14px; }
        .stat-icon { width: 48px; height: 48px; border-radius: 11px; display: flex; align-items: center; justify-content: center; font-size: 20px; background: var(--emerald-50); color: var(--emerald-600); }
        .stat-val { font-size: 24px; font-weight: 800; color: var(--text-main); line-height: 1.2; }
        .stat-lbl { font-size: 12px; color: var(--text-muted); font-weight: 600; }
        .stat-sub { font-size: 11.5px; color: var(--text-muted); }

        .card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; margin-bottom: 20px; }
        .card-header { padding: 16px 20px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .card-header h3 { font-size: 15.5px; font-weight: 700; color: var(--emerald-900); }
        .card-header p { font-size: 12px; color: var(--text-muted); }
        .card-body { padding: 20px; }

        .grid-2 { display: grid; grid-template-columns: 1.5fr 1fr; gap: 18px; }
        .progress-row { margin-bottom: 14px; padding-bottom: 12px; border-bottom: 1px dashed var(--border-color); }
        .progress-row:last-child { margin-bottom: 0; padding-bottom: 0; border-bottom: none; }
        .progress-top { display: flex; justify-content: space-between; font-weight: 600; margin-bottom: 6px; }
        .progress-track { height: 9px; background: #e2e8f0; border-radius: 99px; overflow: hidden; }
        .progress-fill { height: 100%; background: linear-gradient(90deg, var(--emerald-500), var(--emerald-600)); border-radius: 99px; }

        .btn { display: inline-flex; align-items: center; gap: 7px; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; border: none; cursor: pointer; text-decoration: none; transition: .2s; }
        .btn-primary { background: var(--emerald-600); color: #fff; }
        .btn-primary:hover { background: var(--emerald-700); }
        .btn-soft { background: var(--emerald-50); color: var(--emerald-700); border: 1px solid var(--emerald-100); }
        .btn-soft:hover { background: var(--emerald-100); }
        .btn-danger { background: #fee2e2; color: #b91c1c; }
        .btn-danger:hover { background: #fecaca; }
        .btn-sm { padding: 6px 11px; font-size: 12px; }

        .filter-form { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .form-control, .form-select { padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; background: #fff; }
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 13px; }
        .w-100 { width: 100%; }

        .table-wrap { width: 100%; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; color: var(--emerald-900); font-size: 12px; text-transform: uppercase; padding: 12px 14px; border-bottom: 2px solid var(--border-color); text-align: left; }
        td { padding: 11px 14px; border-bottom: 1px solid var(--border-color); vertical-align: middle; }
        .text-center { text-align: center; }

        .badge { display: inline-block; padding: 3px 9px; border-radius: 99px; font-size: 11.5px; font-weight: 700; }
        .badge-h { background: #dcfce7; color: #15803d; }
        .badge-i { background: #fef3c7; color: #b45309; }
        .badge-s { background: #e0f2fe; color: #0369a1; }
        .badge-a { background: #fee2e2; color: #b91c1c; }
        .badge-k { background: var(--emerald-100); color: var(--emerald-900); }

        .status-pills { display: flex; gap: 6px; }
        .status-pills input { display: none; }
        .status-pills label { padding: 5px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer; color: var(--text-muted); }
        .status-pills input[value="H"]:checked + label { background: #dcfce7; color: #15803d; border-color: #86efac; }
        .status-pills input[value="I"]:checked + label { background: #fef3c7; color: #b45309; border-color: #fcd34d; }
        .status-pills input[value="S"]:checked + label { background: #e0f2fe; color: #0369a1; border-color: #7dd3fc; }
        .status-pills input[value="A"]:checked + label { background: #fee2e2; color: #b91c1c; border-color: #fca5a5; }

        .kelas-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(270px, 1fr)); gap: 16px; }
        .kelas-box { border: 1px solid var(--border-color); border-top: 4px solid var(--emerald-600); border-radius: 10px; padding: 16px; background: #fff; }
        .kelas-box h4 { font-size: 16px; color: var(--emerald-900); }
        .kelas-box p { font-size: 12.5px; color: var(--text-muted); margin-top: 4px; }
        .kelas-actions { margin-top: 14px; padding-top: 12px; border-top: 1px solid var(--border-color); display: flex; justify-content: flex-end; gap: 8px; }

        @media (max-width: 1024px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .grid-2 { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main { margin-left: 0; max-width: 100vw; padding: 16px; }
            .btn-toggle-nav { display: inline-flex; align-items: center; justify-content: center; }
            .stats-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="wrapper">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon"><i class="fa-solid fa-leaf"></i></div>
            <div class="brand-text">
                <h2>HADIRSMART</h2>
                <span>Sistem Kehadiran Siswa</span>
            </div>
        </div>
        <nav class="nav-menu">
            <div class="nav-section">MENU UTAMA</div>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-pie"></i> <span>Dashboard</span>
            </a>
            <a href="{{ route('kehadiran.index') }}" class="nav-link {{ request()->routeIs('kehadiran.index') ? 'active' : '' }}">
                <i class="fa-solid fa-clipboard-user"></i> <span>Pencatatan Kehadiran</span>
            </a>
            <a href="{{ route('kehadiran.rekap') }}" class="nav-link {{ request()->routeIs('kehadiran.rekap') ? 'active' : '' }}">
                <i class="fa-solid fa-file-pdf"></i> <span>Rekapitulasi & PDF</span>
            </a>

            <div class="nav-section">MASTER DATA</div>
            <a href="{{ route('siswa.index') }}" class="nav-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}">
                <i class="fa-solid fa-user-graduate"></i> <span>Data Siswa</span>
            </a>
            <a href="{{ route('kelas.index') }}" class="nav-link {{ request()->routeIs('kelas.*') ? 'active' : '' }}">
                <i class="fa-solid fa-chalkboard-user"></i> <span>Data Kelas</span>
            </a>
        </nav>
        <div class="sidebar-footer">
            Laravel Framework • Tema Hijau
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div class="topbar-left">
                <button class="btn-toggle-nav" id="toggleNav" type="button"><i class="fa-solid fa-bars"></i></button>
                <div>
                    <h1>@yield('header_title', 'Dashboard')</h1>
                    <p>@yield('header_subtitle', 'Sistem Informasi Kehadiran Siswa')</p>
                </div>
            </div>
            <div class="date-pill">
                <i class="fa-regular fa-calendar-check"></i>
                {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
            </div>
            <span style="font-size:12px;color:var(--text-muted);font-weight:600;">{{ auth()->user()->name ?? 'Pengguna' }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-right-from-bracket"></i> Keluar</button>
            </form>
        </header>

        @if(session('success'))
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script>
    document.getElementById('toggleNav')?.addEventListener('click', () => {
        document.getElementById('sidebar').classList.toggle('open');
    });
</script>
@stack('scripts')
</body>
</html>

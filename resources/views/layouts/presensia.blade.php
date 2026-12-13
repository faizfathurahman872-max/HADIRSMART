<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HADIRSMART - @yield('title', 'Dashboard')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --charcoal: #18181B;
            --charcoal-2: #27272A;
            --gray: #3F3F46;
            --red: #DC2626;
            --red-dark: #B91C1C;
            --red-light: #FEE2E2;
            --white: #FFFFFF;
            --background: #F4F4F5;
            --text: #18181B;
            --muted: #71717A;
            --border: #E4E4E7;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', Arial, sans-serif;
        }

        body {
            background: var(--background);
            color: var(--text);
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            background: var(--charcoal);
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            padding: 24px 16px;
            overflow-y: auto;
            z-index: 50;
            transition: transform .25s ease;
        }

        .brand {
            padding: 8px 12px 28px;
            border-bottom: 1px solid var(--gray);
            margin-bottom: 25px;
        }

        .brand h2 {
            font-size: 23px;
            letter-spacing: 1px;
        }

        .brand span {
            color: #F87171;
        }

        .brand p {
            color: #A1A1AA;
            font-size: 11px;
            margin-top: 7px;
        }

        .menu-title {
            color: #A1A1AA;
            font-size: 11px;
            font-weight: 700;
            margin: 20px 12px 10px;
            letter-spacing: 1px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 14px;
            color: #D4D4D8;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 6px;
            font-size: 13px;
            transition: .2s;
        }

        .menu a i {
            width: 18px;
            text-align: center;
        }

        .menu a:hover {
            background: var(--charcoal-2);
            color: white;
        }

        .menu a.active {
            background: var(--red);
            color: white;
            font-weight: 700;
            box-shadow: 0 4px 12px #DC262644;
        }

        .main {
            margin-left: 260px;
            min-height: 100vh;
        }

        .topbar {
            height: 75px;
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
            position: sticky;
            top: 0;
            z-index: 40;
        }

        .topbar h3 {
            font-size: 19px;
        }

        .topbar-left,
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .menu-toggle {
            display: none;
            width: 38px;
            height: 38px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: white;
            color: var(--text);
            cursor: pointer;
        }

        .user-info {
            font-size: 13px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            background: var(--red-light);
            color: var(--red);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: 800;
        }

        .content {
            padding: 30px;
        }

        .page-title,
        .page-heading {
            margin-bottom: 25px;
        }

        .page-title h2,
        .page-heading h1 {
            font-size: 25px;
            margin-bottom: 7px;
        }

        .page-title p,
        .page-heading p {
            color: var(--muted);
            font-size: 14px;
        }

        .cards,
        .dashboard-grid,
        .quick-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .card,
        .panel,
        .dashboard-stat,
        .quick-item,
        .absensi-card,
        .report-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            border: 1px solid var(--border);
            box-shadow: 0 3px 10px #00000008;
            margin-bottom: 20px;
        }

        .card h4,
        .dashboard-stat small {
            color: var(--muted);
            font-size: 13px;
            font-weight: 500;
        }

        .card h2,
        .dashboard-stat h2 {
            font-size: 28px;
            margin-top: 13px;
            color: var(--charcoal);
        }

        .card-icon,
        .stat-icon {
            width: 42px;
            height: 42px;
            background: var(--red-light);
            color: var(--red);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            margin-bottom: 15px;
            font-size: 20px;
        }

        .panel h3,
        .card-title,
        .panel-top h3 {
            margin-bottom: 18px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: var(--red);
            color: white;
            padding: 11px 17px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .btn:hover {
            background: var(--red-dark);
        }

        .btn-secondary {
            background: var(--charcoal-2);
        }

        .btn-primary {
            background: var(--red);
            color: white;
        }

        .btn-danger {
            background: var(--red-light);
            color: var(--red-dark);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #F4F4F5;
            color: #52525B;
            text-align: left;
            padding: 13px;
            font-size: 13px;
        }

        td {
            padding: 13px;
            border-bottom: 1px solid var(--border);
            font-size: 13px;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: var(--red-light);
            color: var(--red-dark);
            font-size: 11px;
        }

        .alert-success {
            background: #DCFCE7;
            color: #166534;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .alert-danger,
        .alert-error {
            background: var(--red-light);
            color: var(--red-dark);
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .form-control,
        .form-select,
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 11px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: white;
            outline: none;
        }

        .form-control:focus,
        .form-select:focus,
        .form-group input:focus,
        .form-group select:focus {
            border-color: var(--red);
            box-shadow: 0 0 0 3px #FEE2E2;
        }

        .logout {
            margin-top: 30px;
            border-top: 1px solid var(--gray);
            padding-top: 18px;
        }

        .logout form {
            width: 100%;
        }

        .logout button {
            width: 100%;
        }

        .sidebar-overlay {
            display: none;
        }

        @media(max-width: 1100px) {
            .cards,
            .dashboard-grid,
            .quick-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 800px) {
            .sidebar {
                width: 260px;
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-overlay {
                display: block;
                position: fixed;
                inset: 0;
                background: #00000055;
                z-index: 45;
                opacity: 0;
                visibility: hidden;
                transition: .25s;
            }

            .sidebar-overlay.open {
                opacity: 1;
                visibility: visible;
            }

            .main {
                margin-left: 0;
            }

            .menu-toggle {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .content {
                padding: 18px 15px;
            }

            .topbar {
                height: 70px;
                padding: 0 15px;
            }

            .cards,
            .dashboard-grid,
            .quick-grid {
                grid-template-columns: 1fr;
            }

            .card,
            .panel,
            .absensi-card,
            .report-card {
                overflow-x: auto;
            }

            .user-info div:last-child {
                display: none;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <h2>HADIR<span>SMART</span></h2>
            <p>Sistem Informasi Kehadiran Siswa</p>
        </div>

        <div class="menu-title">MENU UTAMA</div>
        <nav class="menu">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-house"></i><span>Dashboard</span>
            </a>
            <a href="{{ route('siswa.index') }}" class="{{ request()->routeIs('siswa.*') ? 'active' : '' }}">
                <i class="fas fa-user-graduate"></i><span>Data Siswa</span>
            </a>
            <a href="{{ route('kelas.index') }}" class="{{ request()->routeIs('kelas.*') ? 'active' : '' }}">
                <i class="fas fa-school"></i><span>Data Kelas</span>
            </a>
            <a href="{{ route('kehadiran.index') }}" class="{{ request()->routeIs('kehadiran.*') ? 'active' : '' }}">
                <i class="fas fa-clipboard-check"></i><span>Absensi</span>
            </a>
            <a href="{{ route('rekapitulasi.index') }}" class="{{ request()->routeIs('rekapitulasi.*') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i><span>Rekapitulasi</span>
            </a>
            <a href="{{ route('laporan.kehadiran') }}" class="{{ request()->routeIs('laporan.kehadiran*') ? 'active' : '' }}">
                <i class="fas fa-file-lines"></i><span>Laporan Kehadiran</span>
            </a>
        </nav>

        <div class="menu-title">PENGATURAN</div>
        <nav class="menu">
            <a href="{{ route('akun.index') }}" class="{{ request()->routeIs('akun.*') ? 'active' : '' }}">
                <i class="fas fa-user-gear"></i><span>Pengaturan Akun</span>
            </a>
        </nav>

        <div class="logout">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn">
                    <i class="fas fa-right-from-bracket"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <main class="main">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="menu-toggle" id="menuToggle" aria-label="Buka menu">
                    <i class="fas fa-bars"></i>
                </button>
                <h3>@yield('heading', 'Dashboard')</h3>
            </div>

            <div class="user-info">
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div>
                    <strong>{{ auth()->user()->name ?? 'Administrator' }}</strong>
                    <br>
                    <small style="color:#71717A">{{ auth()->user()->role === 'admin' ? 'Administrator' : 'Guru' }}</small>
                </div>
            </div>
        </header>

        <section class="content">
            @if(session('success'))
                <div class="alert-success">
                    <i class="fas fa-circle-check"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert-danger">
                    <i class="fas fa-circle-exclamation"></i> {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert-danger">
                    <i class="fas fa-circle-exclamation"></i> {{ $errors->first() }}
                </div>
            @endif

            @yield('content')
        </section>
    </main>

    <script>
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const menuToggle = document.getElementById('menuToggle');

        function closeSidebar() {
            sidebar?.classList.remove('open');
            sidebarOverlay?.classList.remove('open');
        }

        menuToggle?.addEventListener('click', () => {
            sidebar?.classList.toggle('open');
            sidebarOverlay?.classList.toggle('open');
        });

        sidebarOverlay?.addEventListener('click', closeSidebar);
    </script>
    @stack('scripts')
</body>
</html>
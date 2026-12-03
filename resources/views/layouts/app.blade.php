<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Presensi Siswa RFID')</title>
    <style>
        :root {
            color-scheme: light;
            --paper: #f5f4ef;
            --surface: #fffefa;
            --ink: #252823;
            --muted: #777a70;
            --line: #e5e4dc;
            --line-dark: #d4d4ca;
            --forest: #46574b;
            --forest-soft: #edf0e9;
            --sand: #f0ede3;
            --red-soft: #f4e9e5;
            --red-ink: #875a4e;
        }
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; background: var(--paper); color: var(--ink); font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; font-size: 15px; line-height: 1.55; }
        a { color: var(--forest); text-decoration: none; }
        a:hover { color: #29392f; }
        button, input, select, textarea { font: inherit; }
        .site-header { position: sticky; z-index: 5; top: 0; border-bottom: 1px solid var(--line); background: rgba(255, 254, 250, .96); }
        .header-inner { display: flex; align-items: center; justify-content: space-between; gap: 28px; width: min(1240px, calc(100% - 64px)); min-height: 72px; margin: 0 auto; }
        .brand { display: inline-flex; align-items: center; gap: 11px; color: var(--ink); font-size: 14px; font-weight: 700; letter-spacing: -.02em; white-space: nowrap; }
        .brand-mark { display: grid; width: 34px; height: 34px; place-items: center; border: 1px solid #d8dbd1; border-radius: 9px; background: var(--forest-soft); color: var(--forest); font-size: 12px; letter-spacing: .08em; }
        nav { display: flex; align-items: center; gap: 5px; }
        nav .nav-link { padding: 9px 12px; border-radius: 7px; color: #696d64; font-size: 13px; font-weight: 550; transition: background .15s ease, color .15s ease; }
        nav .nav-link:hover, nav .nav-link.active { background: #f0f0e9; color: var(--ink); }
        nav .spacer { display: none; }
        nav form { margin-left: 8px; }
        .account-name { padding-left: 13px; border-left: 1px solid var(--line); color: var(--muted); font-size: 12px; }
        main { width: min(1240px, calc(100% - 64px)); min-height: calc(100vh - 73px); margin: 0 auto; padding: 42px 0 64px; }
        h1, h2, h3, p { margin-top: 0; }
        h1 { margin-bottom: 8px; font-size: clamp(27px, 3vw, 36px); font-weight: 620; letter-spacing: -.045em; line-height: 1.15; }
        h2 { margin: 0 0 17px; font-size: 17px; font-weight: 650; letter-spacing: -.02em; }
        h3 { margin-bottom: 6px; font-size: 14px; font-weight: 650; }
        .eyebrow { margin-bottom: 9px; color: var(--muted); font-size: 11px; font-weight: 700; letter-spacing: .13em; text-transform: uppercase; }
        .page-heading { display: flex; align-items: end; justify-content: space-between; gap: 20px; margin-bottom: 27px; }
        .page-heading p { margin-bottom: 0; }
        .page-date { color: var(--muted); font-size: 13px; white-space: nowrap; }
        .muted { color: var(--muted); font-size: 13px; }
        .card { margin-bottom: 18px; padding: 22px; border: 1px solid var(--line); border-radius: 11px; background: var(--surface); box-shadow: 0 2px 8px rgba(36, 38, 30, .025); }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 14px; }
        .stat { min-height: 112px; padding: 18px 19px; border: 1px solid var(--line); border-radius: 10px; background: var(--surface); }
        .stat .num { margin-bottom: 6px; font-size: 30px; font-weight: 620; letter-spacing: -.05em; line-height: 1.1; font-variant-numeric: tabular-nums; }
        label { display: block; margin-bottom: 6px; color: #55594f; font-size: 12px; font-weight: 650; }
        input, select, textarea { width: 100%; min-height: 42px; padding: 9px 11px; border: 1px solid var(--line-dark); border-radius: 7px; outline: none; background: #fffefa; color: var(--ink); font-size: 14px; transition: border-color .15s ease, box-shadow .15s ease; }
        input:focus, select:focus, textarea:focus { border-color: #788879; box-shadow: 0 0 0 3px rgba(92, 113, 94, .12); }
        .btn { display: inline-flex; align-items: center; justify-content: center; min-height: 40px; padding: 8px 15px; border: 1px solid var(--forest); border-radius: 7px; background: var(--forest); color: #fffefa; cursor: pointer; font-size: 13px; font-weight: 600; transition: background .15s ease, border-color .15s ease; }
        .btn:hover { border-color: #35473a; background: #35473a; color: #fffefa; text-decoration: none; }
        .btn.secondary { border-color: var(--line-dark); background: var(--surface); color: #50564d; }
        .btn.secondary:hover { background: #f2f1eb; }
        .form-row { margin-bottom: 16px; }
        .badge { display: inline-flex; align-items: center; min-height: 25px; padding: 3px 9px; border: 1px solid var(--line); border-radius: 999px; background: #f2f1ec; color: #606258; font-size: 11px; font-weight: 650; line-height: 1; text-transform: capitalize; }
        .badge.hadir { border-color: #d9e2d6; background: var(--forest-soft); color: #4c634f; }
        .badge.terlambat { border-color: #e8dfca; background: #f3efe4; color: #796b4d; }
        .badge.pulang { border-color: #dce0db; background: #eef0eb; color: #596257; }
        .flash { margin-bottom: 18px; padding: 12px 15px; border: 1px solid var(--line); border-radius: 8px; font-size: 13px; }
        .flash.success { border-color: #d9e2d6; background: var(--forest-soft); color: #4c634f; }
        .flash.error { border-color: #e8d7d1; background: var(--red-soft); color: var(--red-ink); }
        .table-wrap { overflow-x: auto; margin: 0 -2px; }
        table { width: 100%; margin: 4px 0 0; border-collapse: collapse; text-align: left; }
        th { padding: 11px 13px; border-bottom: 1px solid var(--line-dark); color: #85877e; font-size: 10px; font-weight: 700; letter-spacing: .09em; text-transform: uppercase; white-space: nowrap; }
        td { padding: 13px; border-bottom: 1px solid #eeede7; color: #41443d; font-size: 13px; white-space: nowrap; }
        tbody tr:last-child td { border-bottom: 0; }
        tbody tr:hover { background: #faf9f4; }
        .pagination { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 17px; font-size: 13px; }
        .pagination a, .pagination span { padding: 6px 10px; border: 1px solid var(--line); border-radius: 6px; background: var(--surface); color: #565a51; }
        .login-box { max-width: 420px; margin: 30px auto; }
        .hero { display: grid; grid-template-columns: minmax(0, 1.45fr) minmax(250px, .7fr); align-items: center; gap: 55px; min-height: 390px; padding: 42px 0 54px; }
        .hero h1 { max-width: 680px; font-size: clamp(38px, 6vw, 66px); letter-spacing: -.065em; }
        .hero p { max-width: 620px; color: #6d7067; font-size: 15px; }
        .hero-note { padding: 25px; border: 1px solid #dedfd5; border-radius: 10px; background: #eeefe8; }
        .hero-note .note-number { margin-bottom: 19px; color: #778071; font-size: 11px; font-weight: 700; letter-spacing: .12em; }
        .hero-note p { margin-bottom: 0; color: #666b61; font-size: 13px; }
        .gate-list { display: flex; gap: 9px; flex-wrap: wrap; margin-top: 24px; }
        .home-details { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; padding-top: 23px; border-top: 1px solid var(--line-dark); }
        .home-details h2 { margin-bottom: 9px; }
        .home-details p, .home-details ol { margin-bottom: 0; color: var(--muted); font-size: 13px; }
        .home-details ol { padding-left: 19px; }
        .home-details li { padding: 3px 0; }
        .profile-strip { display: flex; align-items: center; gap: 0; margin-bottom: 22px; padding: 17px 21px; border: 1px solid var(--line); border-radius: 10px; background: var(--surface); }
        .profile-item { min-width: 0; padding: 0 22px; border-left: 1px solid var(--line); }
        .profile-item:first-child { padding-left: 0; border-left: 0; }
        .profile-item .label { display: block; margin-bottom: 3px; color: #8a8b82; font-size: 10px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
        .profile-item .value { color: #373b34; font-size: 13px; font-weight: 600; }
        .section-title { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 6px; }
        .section-title h2 { margin-bottom: 0; }
        .section-caption { margin-bottom: 14px; color: var(--muted); font-size: 12px; }
        .live-indicator { display: inline-flex; align-items: center; gap: 7px; color: #70756a; font-size: 12px; }
        .live-indicator::before { width: 7px; height: 7px; border-radius: 50%; background: #82917e; content: ""; }
        code { padding: 2px 5px; border-radius: 4px; background: #eeede7; color: #55594f; font-size: .9em; }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 12px; letter-spacing: .02em; }
        @media (max-width: 760px) {
            .header-inner { align-items: flex-start; flex-direction: column; gap: 8px; width: min(100% - 36px, 600px); padding: 14px 0 10px; }
            nav { width: 100%; overflow-x: auto; gap: 2px; padding-bottom: 3px; }
            nav .nav-link { padding: 8px 10px; font-size: 12px; white-space: nowrap; }
            nav form { margin-left: auto; }
            nav form .btn { min-height: 34px; padding: 6px 9px; font-size: 11px; white-space: nowrap; }
            .account-name { display: none; }
            main { width: min(100% - 36px, 600px); padding-top: 29px; }
            .page-heading { align-items: flex-start; flex-direction: column; gap: 7px; margin-bottom: 21px; }
            .card { padding: 17px; }
            .hero { grid-template-columns: 1fr; gap: 20px; min-height: 0; padding: 24px 0 38px; }
            .hero h1 { font-size: clamp(39px, 12vw, 56px); }
            .hero-note { padding: 19px; }
            .home-details { grid-template-columns: 1fr; gap: 23px; }
            .profile-strip { align-items: flex-start; flex-wrap: wrap; row-gap: 17px; }
            .profile-item { width: 50%; padding: 0 12px; }
            .profile-item:nth-child(odd) { padding-left: 0; border-left: 0; }
            .profile-item:nth-child(n+3) { padding-top: 12px; border-top: 1px solid var(--line); }
            th, td { padding: 11px 10px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
    </style>
    @stack('head')
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
        <a class="brand" href="{{ route('home') }}"><span class="brand-mark">PR</span><span>Presensi Sekolah</span></a>
        <nav>
            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
            <a class="nav-link {{ request()->routeIs('pantau') ? 'active' : '' }}" href="{{ route('pantau') }}">Pantau</a>
            <a class="nav-link {{ request()->routeIs('simulasi') ? 'active' : '' }}" href="{{ route('simulasi') }}">Simulasi</a>
            <span class="spacer"></span>
            @auth
                @if (auth()->user()->isAdmin())
                    <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Admin</a>
                @elseif (auth()->user()->isWaliKelas())
                    <a class="nav-link {{ request()->routeIs('walikelas.*') ? 'active' : '' }}" href="{{ route('walikelas.dashboard') }}">Wali kelas</a>
                @elseif (auth()->user()->isSiswa())
                    <a class="nav-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}" href="{{ route('siswa.dashboard') }}">Presensi saya</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <span class="account-name">{{ auth()->user()->name }}</span>
                    <button class="btn secondary" type="submit">Keluar</button>
                </form>
            @else
                <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Masuk</a>
            @endauth
        </nav>
        </div>
    </header>

    <main>
        @if (session('success'))
            <div class="flash success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="flash error">
                <ul style="margin:0;padding-left:18px">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>

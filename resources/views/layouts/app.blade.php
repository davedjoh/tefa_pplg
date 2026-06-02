<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lab TEFA PPLG') — Sistem Peminjaman</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --coral:      #ff6b4a;
            --coral-dk:   #c65d3a;
            --cream:      #f3e6d6;
            --warm:       #7a6c5d;
            --dark:       #2f2a24;

            --bg:         #f5f0eb;
            --surface:    #ffffff;
            --border:     #e2d9cf;
            --border-lt:  #ede6de;

            --tx-1:       #2f2a24;
            --tx-2:       #7a6c5d;
            --tx-3:       #b3a898;

            --r:          8px;
            --shadow:     0 1px 4px rgba(47,42,36,.07);
            --tr:         all .16s ease;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--tx-1);
            font-size: 13.5px;
            line-height: 1.55;
            display: flex;
            min-height: 100vh;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 234px;
            flex-shrink: 0;
            background: var(--dark);
            position: fixed;
            inset: 0 auto 0 0;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 100;
        }

        .sb-logo {
            padding: 22px 18px 20px;
            display: flex;
            align-items: center;
            gap: 11px;
            border-bottom: 1px solid rgba(255,255,255,.06);
        }

        .sb-logo-mark {
            width: 34px; height: 34px;
            background: var(--coral);
            border-radius: 7px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .sb-logo-mark i { color: #fff; font-size: 14px; }

        .sb-logo-text strong {
            display: block;
            color: #f0e8df;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: .1px;
        }

        .sb-logo-text span {
            color: rgba(255,255,255,.3);
            font-size: 11px;
        }

        .sb-nav { flex: 1; padding: 14px 10px; }

        .sb-section {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .8px;
            text-transform: uppercase;
            color: rgba(255,255,255,.2);
            padding: 0 8px;
            margin: 12px 0 5px;
        }

        .sb-link {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 8px 10px;
            border-radius: 6px;
            color: rgba(255,255,255,.45);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: var(--tr);
            margin-bottom: 1px;
        }

        .sb-link i { width: 16px; text-align: center; font-size: 13px; flex-shrink: 0; opacity: .75; }
        .sb-link:hover { background: rgba(255,255,255,.06); color: rgba(255,255,255,.75); }
        .sb-link.active { background: rgba(255,107,74,.13); color: var(--coral); }
        .sb-link.active i { opacity: 1; }

        .sb-foot {
            padding: 14px 10px;
            border-top: 1px solid rgba(255,255,255,.06);
        }

        .sb-user {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 8px 10px;
            border-radius: 6px;
            margin-bottom: 4px;
        }

        .sb-avatar {
            width: 30px; height: 30px;
            background: var(--cream);
            color: var(--coral-dk);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 700;
            flex-shrink: 0;
        }

        .sb-uname { color: rgba(255,255,255,.7); font-size: 12.5px; font-weight: 500; }
        .sb-urole { color: rgba(255,255,255,.28); font-size: 11px; text-transform: capitalize; margin-top: 1px; }

        .sb-logout {
            display: flex; align-items: center; gap: 8px;
            width: 100%; padding: 8px 10px;
            background: none; border: none;
            color: rgba(255,255,255,.3);
            font-size: 12.5px; font-family: 'Inter', sans-serif;
            border-radius: 6px; cursor: pointer;
            transition: var(--tr);
            text-decoration: none;
        }

        .sb-logout:hover { background: rgba(255,80,60,.1); color: #f87171; }

        /* ── MAIN ── */
        .main {
            margin-left: 234px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0 26px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky; top: 0; z-index: 50;
        }

        .topbar-title { font-size: 15px; font-weight: 600; color: var(--tx-1); }
        .topbar-sub   { font-size: 11.5px; color: var(--tx-3); margin-top: 1px; }

        .topbar-date {
            font-size: 11.5px;
            color: var(--tx-2);
        }

        .content { flex: 1; padding: 26px; }

        /* ── ALERTS ── */
        .alert {
            display: flex; align-items: flex-start; gap: 10px;
            padding: 12px 16px;
            border-radius: var(--r);
            margin-bottom: 18px;
            font-size: 13px;
            animation: fadeIn .2s ease;
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(-5px); } to { opacity: 1; transform: none; } }

        .alert-success { background: #f0f9f4; border: 1px solid #b7e3c8; color: #276144; }
        .alert-error   { background: #fdf2f2; border: 1px solid #f5c2c0; color: #8b2a28; }
        .alert-close   { margin-left: auto; background: none; border: none; cursor: pointer; color: inherit; opacity: .45; font-size: 14px; flex-shrink: 0; padding: 0 2px; transition: opacity .15s; }
        .alert-close:hover { opacity: 1; }

        /* ── CARD ── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r);
            box-shadow: var(--shadow);
        }

        .card-hd {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border-lt);
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 10px;
        }

        .card-title { font-size: 14px; font-weight: 600; color: var(--tx-1); }
        .card-sub   { font-size: 11.5px; color: var(--tx-3); margin-top: 2px; }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 8px 16px;
            border-radius: var(--r);
            font-size: 13px; font-weight: 500;
            border: none; cursor: pointer;
            text-decoration: none;
            transition: var(--tr);
            font-family: 'Inter', sans-serif;
            white-space: nowrap;
            line-height: 1;
        }

        .btn-sm { padding: 6px 11px; font-size: 12px; border-radius: 6px; }
        .btn-icon { padding: 6px 9px; }

        .btn-primary { background: var(--coral); color: #fff; }
        .btn-primary:hover { background: var(--coral-dk); }

        .btn-green { background: #2d7a57; color: #fff; }
        .btn-green:hover { background: #235f43; }

        .btn-outline {
            background: var(--surface); color: var(--tx-2);
            border: 1px solid var(--border);
        }
        .btn-outline:hover { background: var(--bg); color: var(--tx-1); border-color: #c9bfb4; }

        /* action buttons — understated */
        .btn-act {
            background: none;
            border: 1px solid var(--border);
            color: var(--tx-2);
        }
        .btn-act:hover { background: var(--bg); color: var(--tx-1); }

        .btn-act-warn { border-color: #f5d9c0; color: #a0540f; background: #fff; }
        .btn-act-warn:hover { background: #fdf4ed; }

        .btn-act-del  { border-color: #f5c2c0; color: #8b2a28; background: #fff; }
        .btn-act-del:hover  { background: #fdf2f2; }

        .btn-act-return { border-color: #b7e3c8; color: #276144; background: #fff; }
        .btn-act-return:hover { background: #f0f9f4; }

        /* ── TABLE ── */
        .tbl-wrap { overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; font-size: 13px; }

        thead tr { background: #faf7f4; }

        th {
            padding: 10px 16px;
            text-align: left;
            font-size: 11px; font-weight: 600;
            color: var(--tx-2);
            text-transform: uppercase;
            letter-spacing: .5px;
            white-space: nowrap;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--border-lt);
            color: var(--tx-1);
            vertical-align: middle;
        }

        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #faf7f4; }

        /* ── BADGES ── */
        .badge {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 4px;
            font-size: 11.5px;
            font-weight: 500;
            letter-spacing: .1px;
        }

        .b-dipinjam    { background: #fdf0e6; color: #a0540f; }
        .b-kembali     { background: #edf7f2; color: #2a6b4a; }
        .b-baik        { background: #edf7f2; color: #2a6b4a; }
        .b-rusak-r     { background: #fdf0e6; color: #a0540f; }
        .b-rusak-b     { background: #fdf2f2; color: #8b2a28; }
        .b-tag         { background: var(--cream); color: var(--coral-dk); }

        /* ── FORMS ── */
        .fg { margin-bottom: 16px; }

        .flabel {
            display: block;
            font-size: 12.5px; font-weight: 500;
            color: var(--tx-1);
            margin-bottom: 5px;
        }

        .flabel .req { color: var(--coral); margin-left: 1px; }
        .flabel .opt { color: var(--tx-3); font-weight: 400; }

        .finput {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid var(--border);
            border-radius: var(--r);
            font-size: 13px;
            font-family: 'Inter', sans-serif;
            color: var(--tx-1);
            background: var(--surface);
            outline: none;
            transition: border-color .15s;
            appearance: none;
        }

        .finput:focus { border-color: var(--coral); }
        .finput::placeholder { color: var(--tx-3); }

        .iw { position: relative; }
        .iw .finput { padding-left: 34px; }
        .iw .ii { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: var(--tx-3); font-size: 12px; pointer-events: none; }

        .fhint { font-size: 11.5px; color: var(--tx-3); margin-top: 4px; }

        .err-box {
            background: #fdf2f2; border: 1px solid #f5c2c0;
            border-radius: var(--r); padding: 12px 15px; margin-bottom: 18px;
        }
        .err-box li {
            font-size: 12.5px; color: #8b2a28;
            display: flex; align-items: flex-start; gap: 6px;
            margin-bottom: 3px; list-style: none;
        }
        .err-box li:last-child { margin-bottom: 0; }

        /* ── FILTER BAR ── */
        .fbar { display: flex; flex-wrap: wrap; align-items: center; gap: 7px; }
        .fbar .finput { padding: 7px 11px; font-size: 12.5px; }
        .fw-200 { width: 190px; }
        .fw-145 { width: 145px; }

        /* ── PAGINATION ── */
        .pg-wrap { padding: 13px 20px; border-top: 1px solid var(--border-lt); }

        /* ── EMPTY STATE ── */
        .empty {
            text-align: center; padding: 52px 20px; color: var(--tx-3);
        }
        .empty i { font-size: 32px; margin-bottom: 10px; display: block; opacity: .35; }
        .empty p { font-size: 13px; }

        /* ── STATS ── */
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px,1fr)); gap: 14px; margin-bottom: 22px; }

        .stat {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r);
            padding: 20px 20px 16px;
            box-shadow: var(--shadow);
        }

        .stat-num   { font-size: 30px; font-weight: 700; color: var(--tx-1); line-height: 1; margin-bottom: 5px; }
        .stat-label { font-size: 12px; color: var(--tx-2); }
        .stat-link  {
            display: inline-flex; align-items: center; gap: 4px;
            font-size: 11.5px; color: var(--coral); text-decoration: none;
            margin-top: 10px; font-weight: 500; opacity: .85;
        }
        .stat-link:hover { opacity: 1; }

        /* ── DETAIL GRID ── */
        .dgrid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }

        .di {
            background: var(--bg);
            border-radius: 6px;
            padding: 13px 14px;
        }
        .di .dl { font-size: 10.5px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; color: var(--tx-3); margin-bottom: 4px; }
        .di .dv { font-size: 13.5px; font-weight: 600; color: var(--tx-1); }
        .di .ds { font-size: 12px; color: var(--tx-2); margin-top: 2px; }

        /* ── AVATAR ── */
        .av {
            width: 30px; height: 30px; border-radius: 50%;
            background: var(--cream); color: var(--coral-dk);
            font-size: 12px; font-weight: 700;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .av-lg {
            width: 54px; height: 54px;
            border-radius: 12px;
            font-size: 20px;
        }

        /* ── ACTIONS ── */
        .acts { display: flex; align-items: center; gap: 5px; }

        /* ── GRID LAYOUTS ── */
        .g-2-3 { display: grid; grid-template-columns: 1fr 310px; gap: 18px; align-items: start; }

        @media (max-width: 960px) { .g-2-3 { grid-template-columns: 1fr; } }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main { margin-left: 0; }
            .dgrid { grid-template-columns: 1fr; }
            .stats { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sb-logo">
        <div class="sb-logo-mark"><i class="fa-solid fa-laptop-code"></i></div>
        <div class="sb-logo-text">
            <strong>Lab TEFA PPLG</strong>
            <span>Sistem Peminjaman</span>
        </div>
    </div>

    <nav class="sb-nav">
        <p class="sb-section">Menu</p>

        <a href="{{ route('dashboard') }}" class="sb-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-house"></i> Dashboard
        </a>

        @auth
            @if(Auth::user()->isAdmin())
                <a href="{{ route('pengguna.index') }}" class="sb-link {{ request()->routeIs('pengguna.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-users"></i> Pengguna
                </a>
                <a href="{{ route('peralatan.index') }}" class="sb-link {{ request()->routeIs('peralatan.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-box"></i> Peralatan
                </a>
            @endif
            <a href="{{ route('peminjaman.index') }}" class="sb-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                <i class="fa-solid fa-clipboard-list"></i> Peminjaman
            </a>
        @endauth
    </nav>

    <div class="sb-foot">
        <div class="sb-user">
            <div class="sb-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            <div>
                <div class="sb-uname">{{ Auth::user()->name }}</div>
                <div class="sb-urole">{{ Auth::user()->role }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="sb-logout" type="submit">
                <i class="fa-solid fa-right-from-bracket"></i> Keluar
            </button>
        </form>
    </div>
</aside>

<!-- MAIN -->
<div class="main">
    <header class="topbar">
        <div>
            <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
            <div class="topbar-sub">@yield('page-subtitle', '')</div>
        </div>
        <div class="topbar-date">{{ now()->format('d M Y') }}</div>
    </header>

    <div class="content">
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check" style="margin-top:1px;flex-shrink:0;"></i>
                <span>{{ session('success') }}</span>
                <button class="alert-close" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation" style="margin-top:1px;flex-shrink:0;"></i>
                <span>{{ session('error') }}</span>
                <button class="alert-close" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script>
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(el => {
            el.style.transition = 'opacity .3s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 300);
        });
    }, 4000);
</script>

</body>
</html>

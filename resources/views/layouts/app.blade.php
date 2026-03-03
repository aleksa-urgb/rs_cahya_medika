<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title', 'Dashboard') — RS Mutu Nasional</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <style>
        :root {
            --primary:    #0F4C81;
            --primary-dark: #0a3561;
            --accent:     #00C9A7;
            --accent-2:   #FF6B35;
            --warning:    #FFBA08;
            --danger:     #EF233C;
            --success:    #06D6A0;
            --surface:    #F7F9FC;
            --sidebar-w:  260px;
            --header-h:   64px;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--surface);
            color: #1a2332;
            font-size: 0.875rem;
        }
        /* ── SIDEBAR ─────────────── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: linear-gradient(170deg, var(--primary-dark) 0%, var(--primary) 60%, #1a6cb5 100%);
            display: flex; flex-direction: column;
            z-index: 1000;
            overflow-y: auto;
            overflow-x: hidden;
            transition: transform .25s ease;
        }
        .sidebar-brand {
            padding: 1.5rem 1.25rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }
        .sidebar-brand .brand-icon {
            width: 40px; height: 40px;
            background: var(--accent);
            border-radius: 10px;
            display: inline-flex; align-items: center; justify-content: center;
            margin-right: .6rem;
        }
        .sidebar-brand .brand-title { color: #fff; font-weight: 800; font-size: 1rem; line-height: 1.2; }
        .sidebar-brand .brand-sub   { color: rgba(255,255,255,.6); font-size: .7rem; }
        .sidebar-user {
            padding: .9rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }
        .sidebar-user .avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: var(--accent);
            display: inline-flex; align-items: center; justify-content: center;
            font-weight: 700; color: #fff; font-size: .85rem; margin-right: .6rem;
        }
        .sidebar-user .user-name { color: #fff; font-weight: 600; font-size: .8rem; }
        .sidebar-user .user-role { color: rgba(255,255,255,.55); font-size: .68rem; }
        .sidebar-menu { flex: 1; padding: .75rem 0; }
        .sidebar-section {
            padding: .4rem 1.25rem .2rem;
            color: rgba(255,255,255,.4);
            font-size: .65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
        }
        .sidebar-link {
            display: flex; align-items: center; gap: .6rem;
            padding: .55rem 1.25rem;
            color: rgba(255,255,255,.75);
            text-decoration: none;
            font-size: .82rem;
            font-weight: 500;
            border-left: 3px solid transparent;
            transition: all .15s;
        }
        .sidebar-link:hover { background: rgba(255,255,255,.08); color: #fff; border-left-color: var(--accent); }
        .sidebar-link.active { background: rgba(255,255,255,.12); color: #fff; border-left-color: var(--accent); font-weight: 600; }
        .sidebar-link .bi { font-size: 1rem; opacity: .85; }
        .sidebar-link .badge-sm { font-size: .6rem; padding: .15rem .4rem; margin-left: auto; }
        .sidebar-footer {
            padding: .75rem 1.25rem;
            border-top: 1px solid rgba(255,255,255,.1);
        }
        /* ── MAIN LAYOUT ───────────── */
        .main-wrapper { margin-left: var(--sidebar-w); min-height: 100vh; }
        .topbar {
            height: var(--header-h);
            background: #fff;
            border-bottom: 1px solid #e5eaf2;
            display: flex; align-items: center;
            padding: 0 1.5rem;
            position: sticky; top: 0; z-index: 900;
            gap: 1rem;
        }
        .topbar-title { font-weight: 700; font-size: 1rem; color: var(--primary); flex: 1; }
        .topbar-actions { display: flex; align-items: center; gap: .75rem; }
        .content { padding: 1.5rem; }
        /* ── CARDS ─────────────────── */
        .card { border: none; border-radius: 14px; box-shadow: 0 1px 6px rgba(0,0,0,.06); }
        .card-header { background: transparent; border-bottom: 1px solid #f0f3f8; padding: 1rem 1.25rem; font-weight: 700; }
        /* ── STAT CARDS ─────────────── */
        .stat-card {
            background: #fff;
            border-radius: 14px;
            padding: 1.25rem;
            display: flex; align-items: center; gap: 1rem;
            box-shadow: 0 1px 6px rgba(0,0,0,.06);
            border: 1px solid #eef2f8;
        }
        .stat-icon {
            width: 52px; height: 52px; border-radius: 13px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }
        .stat-label  { font-size: .73rem; color: #6b7898; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; }
        .stat-value  { font-size: 1.65rem; font-weight: 800; line-height: 1; color: var(--primary); }
        .stat-sub    { font-size: .72rem; color: #8a94ae; margin-top: .15rem; }
        /* ── INDICATOR CARDS ─────────── */
        .ind-card {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #eef2f8;
            padding: 1rem 1.1rem;
            height: 100%;
            position: relative;
            overflow: hidden;
            transition: box-shadow .2s, transform .2s;
        }
        .ind-card:hover { box-shadow: 0 6px 20px rgba(15,76,129,.12); transform: translateY(-2px); }
        .ind-card::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0; height: 3px;
            background: var(--accent);
        }
        .ind-card.success::before { background: var(--success); }
        .ind-card.warning::before { background: var(--warning); }
        .ind-card.danger::before  { background: var(--danger); }
        .ind-card.secondary::before { background: #c8d0e0; }
        .ind-num {
            width: 26px; height: 26px; border-radius: 7px;
            background: var(--primary); color: #fff;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: .7rem; font-weight: 700; margin-bottom: .5rem;
        }
        .ind-title { font-size: .78rem; font-weight: 700; color: #1a2332; line-height: 1.3; margin-bottom: .4rem; }
        .ind-code  { font-size: .65rem; font-weight: 600; color: var(--accent); background: rgba(0,201,167,.1); padding: .1rem .4rem; border-radius: 4px; }
        .ind-value { font-size: 1.8rem; font-weight: 800; line-height: 1; }
        .ind-value.success { color: var(--success); }
        .ind-value.warning { color: var(--warning); }
        .ind-value.danger  { color: var(--danger); }
        .ind-value.secondary { color: #8a94ae; }
        .ind-target { font-size: .7rem; color: #8a94ae; margin-top: .15rem; }
        .ind-progress { height: 5px; border-radius: 99px; background: #f0f3f8; margin: .6rem 0; overflow: hidden; }
        .ind-progress-bar { height: 100%; border-radius: 99px; transition: width .6s ease; }
        .ind-status {
            font-size: .68rem; font-weight: 600;
            padding: .2rem .55rem; border-radius: 99px;
            display: inline-block;
        }
        .ind-status.success { background: rgba(6,214,160,.15); color: #059669; }
        .ind-status.warning { background: rgba(255,186,8,.15); color: #b45309; }
        .ind-status.danger  { background: rgba(239,35,60,.12); color: #b91c1c; }
        .ind-status.secondary { background: #f0f3f8; color: #6b7898; }
        /* ── TABLES ─────────────────── */
        .table { font-size: .8rem; }
        .table th { font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #6b7898; background: #f7f9fc; border-bottom: 2px solid #e5eaf2; }
        .table td { vertical-align: middle; border-color: #f0f3f8; }
        /* ── BADGES ─────────────────── */
        .badge-success { background: rgba(6,214,160,.15); color: #059669; font-weight: 600; }
        .badge-warning { background: rgba(255,186,8,.15); color: #b45309; }
        .badge-danger  { background: rgba(239,35,60,.12); color: #b91c1c; }
        /* ── BUTTONS ─────────────────── */
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }
        .btn-accent { background: var(--accent); border-color: var(--accent); color: #fff; }
        /* ── ALERTS ─────────────────── */
        .alert { border: none; border-radius: 10px; font-size: .82rem; }
        /* ── FORMS ─────────────────── */
        .form-control, .form-select {
            border: 1.5px solid #e0e7f0;
            border-radius: 9px;
            font-size: .82rem;
            padding: .5rem .8rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(15,76,129,.12);
        }
        .form-label { font-size: .78rem; font-weight: 600; color: #374151; margin-bottom: .3rem; }
        /* ── MISC ─────────────────── */
        .section-title { font-weight: 800; font-size: 1rem; color: var(--primary); margin-bottom: .15rem; }
        .section-sub   { font-size: .78rem; color: #6b7898; }
        .period-badge {
            background: rgba(15,76,129,.08);
            color: var(--primary);
            font-size: .75rem; font-weight: 700;
            padding: .25rem .75rem; border-radius: 99px;
        }
        /* ── CHART CONTAINER ────────── */
        .chart-wrap { position: relative; height: 220px; }
        /* ── SCROLL ─────────────────── */
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.2); border-radius: 99px; }
        /* ── RESPONSIVE ─────────────── */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- SIDEBAR --}}
<nav class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="d-flex align-items-center">
            <div class="brand-icon"><i class="bi bi-hospital2 text-white fs-5"></i></div>
            <div>
                <div class="brand-title">RS Mutu Nasional</div>
                <div class="brand-sub">Sistem Monitoring Indikator</div>
            </div>
        </div>
    </div>

    <div class="sidebar-user">
        <div class="d-flex align-items-center">
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
            <div>
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ auth()->user()->role_label }}</div>
                @if(auth()->user()->hospital_code)
                    <div class="user-role">{{ auth()->user()->hospital_code }}</div>
                @endif
            </div>
        </div>
    </div>

    <div class="sidebar-menu">
        <div class="sidebar-section">Utama</div>
        <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard Nasional
        </a>

        @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
        <div class="sidebar-section mt-2">Admin RS</div>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard Admin
        </a>
        <a href="{{ route('admin.indicators.index') }}" class="sidebar-link {{ request()->routeIs('admin.indicators.*') ? 'active' : '' }}">
            <i class="bi bi-clipboard2-data-fill"></i> Input Indikator
        </a>
        <a href="{{ route('admin.indicators.create') }}" class="sidebar-link {{ request()->routeIs('admin.indicators.create') ? 'active' : '' }}">
            <i class="bi bi-plus-circle-fill"></i> Tambah Data
        </a>
        <a href="{{ route('admin.report') }}" class="sidebar-link {{ request()->routeIs('admin.report') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan Bulanan
        </a>
        @endif

        @if(auth()->user()->isSuperAdmin())
        <div class="sidebar-section mt-2">Super Admin</div>
        <a href="{{ route('superadmin.dashboard') }}" class="sidebar-link {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-globe2"></i> Dashboard Nasional SA
        </a>
        <a href="{{ route('superadmin.verifications') }}" class="sidebar-link {{ request()->routeIs('superadmin.verifications') ? 'active' : '' }}">
            <i class="bi bi-patch-check-fill"></i> Verifikasi Data
            @php $pending = \App\Models\IndicatorData::where('status','submitted')->count(); @endphp
            @if($pending > 0)<span class="badge bg-warning badge-sm">{{ $pending }}</span>@endif
        </a>
        <a href="{{ route('superadmin.national-report') }}" class="sidebar-link {{ request()->routeIs('superadmin.national-report') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line-fill"></i> Laporan Nasional
        </a>
        <a href="{{ route('superadmin.users') }}" class="sidebar-link {{ request()->routeIs('superadmin.users*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> Manajemen Pengguna
        </a>
        <a href="{{ route('superadmin.indicators') }}" class="sidebar-link {{ request()->routeIs('superadmin.indicators') ? 'active' : '' }}">
            <i class="bi bi-sliders2-vertical"></i> Kelola Indikator
        </a>
        <a href="{{ route('superadmin.audit-logs') }}" class="sidebar-link {{ request()->routeIs('superadmin.audit-logs') ? 'active' : '' }}">
            <i class="bi bi-journal-text"></i> Audit Log
        </a>
        @endif
    </div>

    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-link w-100 border-0 bg-transparent text-start">
                <i class="bi bi-box-arrow-left"></i> Keluar
            </button>
        </form>
    </div>
</nav>

{{-- MAIN --}}
<div class="main-wrapper">
    {{-- TOP BAR --}}
    <header class="topbar">
        <button class="btn btn-sm d-md-none me-2" id="sidebarToggle" onclick="document.getElementById('sidebar').classList.toggle('open')">
            <i class="bi bi-list fs-5"></i>
        </button>
        <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
        <div class="topbar-actions">
            <span class="period-badge"><i class="bi bi-calendar3 me-1"></i>{{ now()->format('d M Y') }}</span>
            <div class="d-flex align-items-center gap-1">
                <div class="avatar" style="width:32px;height:32px;border-radius:50%;background:var(--primary);display:inline-flex;align-items:center;justify-content:center;color:#fff;font-size:.75rem;font-weight:700;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
            </div>
        </div>
    </header>

    {{-- CONTENT --}}
    <main class="content">
        {{-- ALERTS --}}
        @if(session('success'))
            <div class="alert alert-success d-flex align-items-center gap-2 mb-3" role="alert">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger d-flex align-items-center gap-2 mb-3" role="alert">
                <i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger mb-3">
                <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i>Terdapat kesalahan:</div>
                <ul class="mb-0 ps-3">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>

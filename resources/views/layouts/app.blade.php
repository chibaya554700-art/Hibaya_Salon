<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Hibaya Salon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root { --pink: #E91E8C; --pink-light: #FCE4F3; --dark: #1a1a2e; --sidebar-w: 240px; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DM Sans', sans-serif; background: #f8f5f9; color: #333; display: flex; min-height: 100vh; }
        .sidebar { width: var(--sidebar-w); background: var(--dark); color: #fff; display: flex; flex-direction: column; position: fixed; top: 0; left: 0; height: 100vh; z-index: 100; }
        .sidebar-brand { padding: 28px 24px 20px; font-family: 'Playfair Display', serif; font-size: 1.3rem; color: #fff; border-bottom: 1px solid rgba(255,255,255,.1); }
        .sidebar-brand span { color: var(--pink); }
        .sidebar nav { padding: 16px 0; flex: 1; }
        .sidebar nav a { display: flex; align-items: center; gap: 10px; padding: 11px 24px; color: rgba(255,255,255,.65); text-decoration: none; font-size: .9rem; font-weight: 500; transition: all .2s; }
        .sidebar nav a:hover, .sidebar nav a.active { background: rgba(233,30,140,.15); color: #fff; border-right: 3px solid var(--pink); }
        .sidebar-footer { padding: 16px 24px; border-top: 1px solid rgba(255,255,255,.1); }
        .sidebar-footer form button { background: none; border: none; color: rgba(255,255,255,.5); cursor: pointer; font-size: .85rem; padding: 0; font-family: inherit; }
        .sidebar-footer form button:hover { color: #fff; }
        .main-wrap { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; min-height: 100vh; }
        .topbar { background: #fff; border-bottom: 1px solid #ece8f0; padding: 16px 32px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 50; }
        .topbar h1 { font-family: 'Playfair Display', serif; font-size: 1.4rem; color: var(--dark); }
        .topbar .user { font-size: .85rem; color: #777; }
        .content { padding: 32px; flex: 1; }
        .alert { padding: 12px 18px; border-radius: 8px; margin-bottom: 20px; font-size: .9rem; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .card { background: #fff; border-radius: 12px; box-shadow: 0 1px 4px rgba(0,0,0,.06); padding: 24px; margin-bottom: 24px; }
        .card-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
        .card-title { font-size: 1.05rem; font-weight: 600; color: var(--dark); }
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 9px 18px; border-radius: 8px; font-size: .88rem; font-weight: 500; cursor: pointer; border: none; text-decoration: none; transition: all .18s; }
        .btn-primary { background: var(--pink); color: #fff; }
        .btn-primary:hover { background: #c4177a; }
        .btn-secondary { background: #f0eaf4; color: #555; }
        .btn-secondary:hover { background: #e2d9ea; }
        .btn-danger { background: #dc3545; color: #fff; }
        .btn-danger:hover { background: #b02a37; }
        .btn-success { background: #28a745; color: #fff; }
        .btn-success:hover { background: #218838; }
        .btn-sm { padding: 5px 12px; font-size: .8rem; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: .9rem; }
        th { text-align: left; padding: 10px 14px; font-size: .75rem; text-transform: uppercase; letter-spacing: .05em; color: #999; border-bottom: 2px solid #f0eaf4; }
        td { padding: 12px 14px; border-bottom: 1px solid #f5f0f8; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fdf8ff; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: .85rem; font-weight: 500; color: #555; margin-bottom: 6px; }
        .form-control { width: 100%; padding: 10px 14px; border: 1.5px solid #e0d8ea; border-radius: 8px; font-size: .9rem; font-family: inherit; transition: border .2s; background: #fff; }
        .form-control:focus { outline: none; border-color: var(--pink); box-shadow: 0 0 0 3px rgba(233,30,140,.1); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .invalid-feedback { color: #dc3545; font-size: .8rem; margin-top: 4px; }
        .is-invalid { border-color: #dc3545 !important; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: .75rem; font-weight: 600; }
        .badge-paid { background: #d4edda; color: #155724; }
        .badge-unpaid { background: #f8d7da; color: #721c24; }
        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-confirmed { background: #cce5ff; color: #004085; }
        .badge-completed { background: #d4edda; color: #155724; }
        .badge-cancelled { background: #f8d7da; color: #721c24; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 28px; }
        .stat-card { background: #fff; border-radius: 12px; padding: 20px 22px; box-shadow: 0 1px 4px rgba(0,0,0,.06); display: flex; align-items: center; gap: 16px; }
        .stat-icon { width: 46px; height: 46px; border-radius: 12px; background: var(--pink-light); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .stat-label { font-size: .75rem; color: #999; margin-bottom: 2px; }
        .stat-value { font-size: 1.6rem; font-weight: 700; color: var(--dark); }
    </style>
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-brand">Hibaya<span> Salon</span></div>
    <nav>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            🏠 Dashboard
        </a>
        <a href="{{ route('services.index') }}" class="{{ request()->routeIs('services.*') ? 'active' : '' }}">
            💅 Services
        </a>
        <a href="{{ route('appointments.index') }}" class="{{ request()->routeIs('appointments.*') ? 'active' : '' }}">
            📅 Appointments
        </a>
        <a href="{{ route('payments.index') }}" class="{{ request()->routeIs('payments.*') ? 'active' : '' }}">
            💳 Payments
        </a>
    </nav>
    <div class="sidebar-footer">
        <div style="font-size:.8rem;color:rgba(255,255,255,.4);margin-bottom:8px">{{ auth()->user()->name }}</div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">↖ Log out</button>
        </form>
    </div>
</aside>
<div class="main-wrap">
    <div class="topbar">
        <h1>@yield('title', 'Dashboard')</h1>
        <span class="user">{{ now()->format('l, M d Y') }}</span>
    </div>
    <div class="content">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @yield('content')
    </div>
</div>
</body>
</html>
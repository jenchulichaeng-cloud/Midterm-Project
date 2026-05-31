<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Management System')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --sidebar-bg: #0f172a;
            --sidebar-width: 230px;
            --accent: #3b82f6;
            --accent-light: #eff6ff;
            --green: #10b981;
            --orange: #f59e0b;
            --purple: #8b5cf6;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --bg: #f8fafc;
            --card: #ffffff;
            --sidebar-text: #94a3b8;
            --sidebar-active: #ffffff;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
        }

        /* ── Sidebar ── */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
            padding: 0 0 20px;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 20px 20px 18px;
            border-bottom: 1px solid rgba(255,255,255,0.07);
        }

        .sidebar-brand .brand-icon {
            width: 34px; height: 34px;
            background: var(--accent);
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 17px;
        }

        .sidebar-brand .brand-name {
            font-size: 13px; font-weight: 700;
            color: #fff; line-height: 1.3;
        }

        .sidebar-brand .brand-sub {
            font-size: 11px; color: var(--sidebar-text); font-weight: 400;
        }

        /* Admin profile block */
        .sidebar-profile {
            margin: 16px 14px;
            background: rgba(255,255,255,0.05);
            border-radius: 12px;
            padding: 12px 14px;
            display: flex; align-items: center; gap: 10px;
        }

        .profile-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 14px; font-weight: 700;
            flex-shrink: 0;
        }

        .profile-info .profile-name {
            font-size: 13px; font-weight: 600; color: #fff;
        }

        .profile-info .profile-role {
            font-size: 11px; color: var(--sidebar-text);
        }

        .online-dot {
            width: 8px; height: 8px; background: #10b981;
            border-radius: 50%; margin-top: 2px;
        }

        /* Nav */
        .sidebar-label {
            font-size: 10px; font-weight: 700; letter-spacing: 0.08em;
            color: #475569; text-transform: uppercase;
            padding: 14px 20px 6px;
        }

        .sidebar-nav { list-style: none; padding: 0 10px; }

        .sidebar-nav li a {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 9px;
            color: var(--sidebar-text); text-decoration: none;
            font-size: 13px; font-weight: 500;
            transition: background 0.15s, color 0.15s;
        }

        .sidebar-nav li a:hover { background: rgba(255,255,255,0.06); color: #fff; }
        .sidebar-nav li a.active { background: var(--accent); color: #fff; }
        .sidebar-nav li a .nav-icon { font-size: 16px; }

        .sidebar-footer {
            margin-top: auto; padding: 0 10px;
        }

        .sidebar-footer a {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 9px;
            color: #ef4444; text-decoration: none;
            font-size: 13px; font-weight: 500;
            transition: background 0.15s;
        }

        .sidebar-footer a:hover { background: rgba(239,68,68,0.1); }

        /* ── Main ── */
        .main {
            margin-left: var(--sidebar-width);
            flex: 1;
            padding: 28px 32px;
            min-height: 100vh;
        }

        /* Welcome banner */
        .welcome-banner {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 60%, #6366f1 100%);
            border-radius: 16px;
            padding: 24px 28px;
            color: #fff;
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 24px;
            position: relative; overflow: hidden;
        }

        .welcome-banner::before {
            content: '';
            position: absolute; right: -20px; top: -30px;
            width: 160px; height: 160px;
            background: rgba(255,255,255,0.07);
            border-radius: 50%;
        }

        .welcome-banner::after {
            content: '';
            position: absolute; right: 60px; bottom: -40px;
            width: 110px; height: 110px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }

        .welcome-banner h1 { font-size: 20px; font-weight: 700; }
        .welcome-banner p { font-size: 13px; opacity: 0.8; margin-top: 3px; }
        .welcome-banner .banner-icon { font-size: 48px; opacity: 0.9; }

        /* Stat cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--card);
            border-radius: 14px;
            padding: 18px 20px;
            border: 1px solid var(--border);
            display: flex; align-items: center; gap: 14px;
            transition: box-shadow 0.2s, transform 0.2s;
        }

        .stat-card:hover { box-shadow: 0 4px 20px rgba(0,0,0,0.07); transform: translateY(-2px); }

        .stat-icon {
            width: 44px; height: 44px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; flex-shrink: 0;
        }

        .stat-icon.blue   { background: #eff6ff; }
        .stat-icon.green  { background: #ecfdf5; }
        .stat-icon.orange { background: #fffbeb; }
        .stat-icon.purple { background: #f5f3ff; }

        .stat-label { font-size: 11px; color: var(--text-muted); font-weight: 500; }
        .stat-value { font-size: 26px; font-weight: 700; color: var(--text-main); line-height: 1.1; }

        /* Charts grid */
        .charts-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 24px;
        }

        .card {
            background: var(--card);
            border-radius: 14px;
            border: 1px solid var(--border);
            padding: 20px 22px;
        }

        .card-title {
            font-size: 13px; font-weight: 600; color: var(--text-main);
            display: flex; align-items: center; gap: 6px;
            margin-bottom: 16px;
        }

        /* Bar rows */
        .bar-row { margin-bottom: 12px; }
        .bar-meta { display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px; }
        .bar-name { font-size: 12px; font-weight: 500; color: var(--text-muted); }
        .bar-count { font-size: 12px; font-weight: 700; color: var(--text-main); }
        .bar-track { background: #f1f5f9; border-radius: 99px; height: 8px; overflow: hidden; }
        .bar-fill { height: 100%; border-radius: 99px; transition: width 0.6s ease; }
        .bar-fill.blue   { background: var(--accent); }
        .bar-fill.green  { background: var(--green); }

        /* Recent students table */
        .table-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 16px;
        }

        .view-all {
            font-size: 12px; font-weight: 600; color: var(--accent);
            text-decoration: none;
            display: flex; align-items: center; gap: 4px;
        }

        .view-all:hover { text-decoration: underline; }

        table { width: 100%; border-collapse: collapse; }
        thead th {
            font-size: 11px; font-weight: 600; color: var(--text-muted);
            text-transform: uppercase; letter-spacing: 0.05em;
            padding: 0 10px 10px; text-align: left;
            border-bottom: 1px solid var(--border);
        }

        tbody tr { transition: background 0.15s; }
        tbody tr:hover { background: #f8fafc; }
        tbody td {
            padding: 12px 10px; font-size: 13px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        tbody tr:last-child td { border-bottom: none; }

        .td-num { color: var(--text-muted); font-weight: 500; }
        .td-name { font-weight: 600; }
        .td-email { color: var(--text-muted); }

        .badge {
            display: inline-block;
            padding: 3px 10px; border-radius: 99px;
            font-size: 11px; font-weight: 600;
        }

        .badge-blue   { background: #eff6ff; color: #2563eb; }
        .badge-green  { background: #ecfdf5; color: #059669; }

        /* Alert messages */
        .alert {
            padding: 12px 16px; border-radius: 10px;
            margin-bottom: 20px; font-size: 13px; font-weight: 500;
        }

        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error   { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
    </style>
</head>
<body>

{{-- Sidebar --}}
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">🎓</div>
        <div>
            <div class="brand-name">Student Management</div>
            <div class="brand-sub">System</div>
        </div>
    </div>

    <div class="sidebar-profile">
        <div class="profile-avatar">A</div>
        <div class="profile-info">
            <div class="profile-name">Admin</div>
            <div class="profile-role">System Administrator</div>
            <div class="online-dot" style="margin-top:4px"></div>
        </div>
    </div>

    <div class="sidebar-label">Main Menu</div>
    <ul class="sidebar-nav">
        <li>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="nav-icon">📊</span> Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.*') && !request()->routeIs('students.create') ? 'active' : '' }}">
                <span class="nav-icon">👥</span> Students
            </a>
        </li>
        <li>
            <a href="{{ route('students.create') }}" class="{{ request()->routeIs('students.create') ? 'active' : '' }}">
                <span class="nav-icon">➕</span> Add Student
            </a>
        </li>
    </ul>

    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" style="width:100%;background:none;border:none;cursor:pointer;">
                <a href="#" onclick="event.preventDefault(); this.closest('form').submit();">
                    <span>🚪</span> Logout
                </a>
            </button>
        </form>
    </div>
</aside>

{{-- Main Content --}}
<main class="main">
    @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">❌ {{ session('error') }}</div>
    @endif

    @yield('content')
</main>

</body>
</html>
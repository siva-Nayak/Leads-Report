<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Customer Care Dashboard' }}</title>
    <style>
        :root {
            --bg: #f6f7f9;
            --surface: #ffffff;
            --text: #17202a;
            --muted: #64748b;
            --line: #d9e0e8;
            --primary: #0f766e;
            --primary-dark: #115e59;
            --warning: #b45309;
            --danger: #b91c1c;
            --ok: #15803d;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: var(--bg);
            color: var(--text);
        }
        a { color: inherit; text-decoration: none; }
        .shell { min-height: 100vh; display: grid; grid-template-columns: 240px 1fr; }
        .side {
            background: #17202a;
            color: #f8fafc;
            padding: 22px 18px;
        }
        .brand { font-size: 22px; font-weight: 700; margin-bottom: 24px; }
        .nav { display: grid; gap: 8px; }
        .nav a, .logout {
            display: block;
            width: 100%;
            padding: 10px 12px;
            border-radius: 6px;
            color: #dbeafe;
            background: transparent;
            border: 0;
            text-align: left;
            font: inherit;
            cursor: pointer;
        }
        .nav a:hover, .logout:hover { background: rgba(255,255,255,.1); }
        .main { padding: 24px; overflow-x: auto; }
        .topbar {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: center;
            margin-bottom: 18px;
        }
        h1 { margin: 0; font-size: 26px; }
        h2 { margin: 0 0 14px; font-size: 18px; }
        .muted { color: var(--muted); }
        .grid { display: grid; gap: 16px; }
        .metrics { grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); }
        .two { grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); }
        .card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 18px;
        }
        .metric-label { color: var(--muted); font-size: 13px; }
        .metric-value { font-size: 30px; font-weight: 700; margin-top: 6px; }
        form.grid-form { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 12px; align-items: end; }
        label { display: grid; gap: 6px; font-size: 13px; color: var(--muted); }
        input, select, textarea {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 6px;
            padding: 10px 11px;
            font: inherit;
            background: #fff;
            color: var(--text);
        }
        textarea { min-height: 90px; resize: vertical; }
        .span-2 { grid-column: span 2; }
        button, .button {
            border: 0;
            border-radius: 6px;
            background: var(--primary);
            color: white;
            padding: 10px 14px;
            font: inherit;
            cursor: pointer;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-height: 40px;
        }
        button:hover, .button:hover { background: var(--primary-dark); }
        .ghost { background: #e2e8f0; color: #17202a; }
        .ghost:hover { background: #cbd5e1; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border-bottom: 1px solid var(--line); padding: 11px 8px; text-align: left; vertical-align: top; }
        th { color: var(--muted); font-size: 13px; font-weight: 700; }
        .badge { display: inline-block; border-radius: 999px; padding: 4px 9px; font-size: 12px; background: #e2e8f0; }
        .badge.ok { background: #dcfce7; color: var(--ok); }
        .badge.warn { background: #fef3c7; color: var(--warning); }
        .badge.danger { background: #fee2e2; color: var(--danger); }
        .alert { padding: 10px 12px; border-radius: 6px; margin-bottom: 14px; }
        .alert.success { background: #dcfce7; color: #166534; }
        .alert.error { background: #fee2e2; color: #991b1b; }
        .auth-wrap { min-height: 100vh; display: grid; place-items: center; padding: 20px; }
        .auth-panel { width: min(440px, 100%); display: grid; gap: 26px; }
        .app-heading { text-align: center; }
        .app-logo {
            width: 48px;
            height: 48px;
            margin: 0 auto 14px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            color: #fff;
            background: #0f766e;
            box-shadow: 0 12px 24px rgba(15, 118, 110, .22);
            font-size: 24px;
            font-weight: 700;
        }
        .app-title { font-size: 22px; font-weight: 700; color: #020617; }
        .app-subtitle { margin-top: 6px; font-size: 13px; color: var(--muted); }
        .auth-card { width: 100%; background: #fff; border: 1px solid var(--line); border-radius: 8px; padding: 24px; }
        .auth-card h1 { margin-bottom: 6px; }
        .auth-intro { text-align: center; }
        .auth-card form { display: grid; gap: 14px; margin-top: 18px; }
        .auth-card .actions { justify-content: center; }
        .actions { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
        .pagination { margin-top: 14px; }

        @media (max-width: 760px) {
            .shell { grid-template-columns: 1fr; }
            .side { position: static; }
            .span-2 { grid-column: span 1; }
            .topbar { align-items: flex-start; flex-direction: column; }
        }
    </style>
</head>
<body>
    @isset($auth)
        <div class="auth-wrap">{{ $slot }}</div>
    @else
        <div class="shell">
            <aside class="side">
                <div class="brand">Kinetiq CRM</div>
                <nav class="nav">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <a href="{{ route('user-management') }}">User Management</a>
                    <a href="{{ route('complaints.index') }}">Complaints</a>
                    <a href="{{ route('reviews.index') }}">Reviews</a>
                    <a href="{{ route('low-ratings') }}">Low Rating Customers</a>
                    <a href="{{ route('reports.index') }}">Reports</a>
                    <a href="{{ route('bsd-management.index') }}">BSD Management</a>
                    <a href="{{ route('bsd-data.index') }}">BSD Data</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="logout" type="submit">Logout</button>
                    </form>
                </nav>
            </aside>
            <main class="main">
                <div class="topbar">
                    <div>
                        <h1>{{ $title ?? 'Dashboard' }}</h1>
                        <div class="muted">{{ auth()->user()->name ?? '' }} {{ auth()->user()->role ?? '' }}</div>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert success">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert error">{{ $errors->first() }}</div>
                @endif

                {{ $slot }}
            </main>
        </div>
    @endisset
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin — Hendra Motor</title>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Barlow',sans-serif; background:#111; color:#fff; display:flex; flex-direction:column; min-height:100vh; }
        .header { background:#0d0d0d; border-bottom:1px solid #222; padding:16px 28px; display:flex; align-items:center; justify-content:space-between; }
        .header h1 { font-size:16px; font-weight:700; }
        .header h1 span { color:#e87722; }
        .logout-btn { background:transparent; border:1px solid #333; color:#888; padding:7px 16px; border-radius:8px; font-size:13px; cursor:pointer; font-family:'Barlow',sans-serif; }
        .logout-btn:hover { border-color:#e87722; color:#e87722; }
        .layout { display:flex; flex:1; min-height:calc(100vh - 57px); }
        .sidebar { width:200px; background:#0d0d0d; border-right:1px solid #222; padding:16px 0; }
        .sidebar a { display:flex; align-items:center; gap:8px; padding:10px 20px; font-size:13px; color:#888; text-decoration:none; }
        .sidebar a:hover, .sidebar a.active { background:#1a1a1a; color:#fff; border-left:3px solid #e87722; }
        .content { flex:1; padding:28px; }
        .stats { display:grid; grid-template-columns:repeat(3,1fr); gap:14px; margin-bottom:28px; }
        .stat-card { background:#1a1a1a; border:1px solid #2a2a2a; border-radius:10px; padding:20px; }
        .stat-label { color:#555; font-size:11px; font-weight:700; letter-spacing:.5px; margin-bottom:8px; }
        .stat-number { color:#fff; font-size:30px; font-weight:700; }
        .stat-number.orange { color:#e87722; }
        .section-title { color:#fff; font-size:15px; font-weight:700; margin-bottom:16px; }
        table { width:100%; border-collapse:collapse; }
        thead tr { background:#161616; }
        th { padding:10px 16px; text-align:left; color:#555; font-size:11px; font-weight:700; letter-spacing:.5px; }
        td { padding:12px 16px; border-top:1px solid #1f1f1f; font-size:13px; color:#ccc; }
        .badge { background:#2a1a0a; color:#e87722; font-size:11px; font-weight:700; padding:3px 10px; border-radius:20px; }
        .empty { text-align:center; color:#555; padding:32px; }
    </style>
</head>
<body>

<header class="header">
    <h1>HENDRA <span>MOTOR</span> — Admin Panel</h1>
    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout-btn">Logout</button>
    </form>
</header>

<div class="layout">
    <aside class="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            📊 Dashboard
        </a>
        <a href="{{ route('admin.layanan.index') }}" class="{{ request()->routeIs('admin.layanan.*') ? 'active' : '' }}">
            🔧 Layanan
        </a>
    </aside>

    <main class="content">
        <div class="stats">
            <div class="stat-card">
                <div class="stat-label">TOTAL BOOKING</div>
                <div class="stat-number orange">{{ $totalBooking }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">DATA LAYANAN</div>
                <div class="stat-number">{{ $totalLayanan }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">TESTIMONI</div>
                <div class="stat-number">{{ $totalTestimoni }}</div>
            </div>
        </div>

        <div class="section-title">Booking Terbaru</div>
        <table>
            <thead>
                <tr>
                    <th>No</th><th>Nama</th><th>Motor</th><th>Layanan</th><th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookingTerbaru as $i => $b)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $b->nama }}</td>
                    <td>{{ $b->motor }}</td>
                    <td><span class="badge">{{ $b->layanan }}</span></td>
                    <td>{{ $b->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="empty">Belum ada data booking.</td></tr>
                @endforelse
            </tbody>
        </table>
    </main>
</div>

</body>
</html>
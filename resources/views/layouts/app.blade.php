<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MyPets') — MyPets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --mp-blue:   #1a3a6b;
            --mp-blue2:  #234d94;
            --mp-orange: #e8611a;
            --mp-orange2:#f07a3a;
            --mp-light:  #f4f6fb;
            --mp-border: #e2e6f0;
            --sidebar-w: 230px;
        }
        body { background: var(--mp-light); font-family: 'Segoe UI', sans-serif; font-size: 0.9rem; }

        /* ── Sidebar ── */
        #sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: #fff;
            border-right: 1px solid var(--mp-border);
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
        }
        .sidebar-brand {
            padding: 14px 16px;
            border-bottom: 1px solid var(--mp-border);
        }
        .nav-section {
            padding: 14px 16px 4px;
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: #9ca3af;
            font-weight: 600;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #374151;
            padding: 9px 16px;
            margin: 1px 8px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 0.855rem;
            transition: all 0.15s;
        }
        .sidebar-link i { width: 18px; text-align: center; font-size: 0.95rem; color: #6b7280; }
        .sidebar-link:hover { background: #f3f4f6; color: var(--mp-blue); }
        .sidebar-link:hover i { color: var(--mp-blue); }
        .sidebar-link.active { background: #eef1f8; color: var(--mp-blue); font-weight: 600; border-left: 3px solid var(--mp-orange); }
        .sidebar-link.active i { color: var(--mp-orange); }

        .sidebar-footer {
            margin-top: auto;
            padding: 14px 8px;
            border-top: 1px solid var(--mp-border);
        }
        .btn-logout {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #ef4444;
            padding: 9px 16px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 0.855rem;
            width: 100%;
            background: none;
            border: none;
            cursor: pointer;
            transition: all 0.15s;
        }
        .btn-logout:hover { background: #fef2f2; }

        /* ── Main ── */
        #main { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }

        /* ── Topbar ── */
        #topbar {
            background: #fff;
            border-bottom: 1px solid var(--mp-border);
            padding: 10px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky; top: 0; z-index: 99;
        }
        .topbar-title { font-size: 0.95rem; font-weight: 600; color: var(--mp-blue); margin: 0; }
        .user-chip {
            display: flex; align-items: center; gap: 9px;
        }
        .user-avatar {
            width: 32px; height: 32px; border-radius: 50%;
            background: var(--mp-orange);
            color: #fff; font-weight: 700; font-size: 0.75rem;
            display: flex; align-items: center; justify-content: center;
        }
        .user-name  { font-size: 0.83rem; font-weight: 600; color: var(--mp-blue); }
        .user-role  { font-size: 0.7rem; color: #6b7280; text-transform: capitalize; }

        /* ── Content ── */
        #content { padding: 24px; flex: 1; }

        /* ── Stat cards ── */
        .stat-card {
            background: #fff;
            border: 1px solid var(--mp-border);
            border-radius: 10px;
            padding: 18px 20px;
            display: flex; align-items: center; gap: 14px;
        }
        .stat-icon {
            width: 44px; height: 44px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem; flex-shrink: 0;
        }
        .stat-val   { font-size: 1.5rem; font-weight: 700; color: var(--mp-blue); line-height: 1; }
        .stat-label { font-size: 0.75rem; color: #6b7280; margin-top: 2px; }

        /* ── Card ── */
        .mp-card { background: #fff; border: 1px solid var(--mp-border); border-radius: 10px; }
        .mp-card-header {
            padding: 14px 18px;
            border-bottom: 1px solid var(--mp-border);
            font-weight: 600; color: var(--mp-blue);
            display: flex; align-items: center; justify-content: space-between;
            border-radius: 10px 10px 0 0;
        }

        /* ── Table ── */
        .table th {
            font-size: 0.72rem; text-transform: uppercase;
            letter-spacing: 0.05em; color: #6b7280;
            font-weight: 600; border-bottom: 1px solid var(--mp-border);
            background: #f9fafb; padding: 10px 14px;
        }
        .table td { font-size: 0.855rem; vertical-align: middle; padding: 10px 14px; color: #374151; }
        .table tbody tr:hover { background: #f9fafb; }

        /* ── Badges status ── */
        .badge-menunggu { background:#fef3c7; color:#92400e; padding:3px 10px; border-radius:20px; font-size:0.72rem; font-weight:600; }
        .badge-sedang   { background:#ffedd5; color:#9a3412; padding:3px 10px; border-radius:20px; font-size:0.72rem; font-weight:600; }
        .badge-selesai  { background:#d1fae5; color:#065f46; padding:3px 10px; border-radius:20px; font-size:0.72rem; font-weight:600; }
        .badge-dp       { background:#fef3c7; color:#92400e; padding:3px 10px; border-radius:20px; font-size:0.72rem; font-weight:600; }
        .badge-lunas    { background:#d1fae5; color:#065f46; padding:3px 10px; border-radius:20px; font-size:0.72rem; font-weight:600; }

        /* ── Buttons ── */
        .btn-mp-primary { background: var(--mp-blue); color: #fff; border: none; border-radius: 7px; padding: 7px 16px; font-size: 0.83rem; }
        .btn-mp-primary:hover { background: var(--mp-blue2); color: #fff; }
        .btn-mp-orange  { background: var(--mp-orange); color: #fff; border: none; border-radius: 7px; padding: 7px 16px; font-size: 0.83rem; }
        .btn-mp-orange:hover { background: var(--mp-orange2); color: #fff; }
        .btn-mp-sm { padding: 4px 12px; font-size: 0.78rem; border-radius: 6px; }
    </style>
    @stack('styles')
</head>
<body>

{{-- SIDEBAR --}}
<div id="sidebar">
    <div class="sidebar-brand" style="padding: 14px 16px;">
        <img src="{{ asset('logo.png') }}" alt="MYpets" style="height:44px; width:100%; object-fit:contain; object-position:left;">
    </div>

    @auth
        @if(Auth::user()->role === 'kasir')
            <div class="nav-section">Menu</div>
            <a href="{{ route('kasir.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('kasir.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('kasir.customer.index') }}"
               class="sidebar-link {{ request()->routeIs('kasir.customer.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Data Customer
            </a>
            <div class="nav-section">Transaksi</div>
            <a href="{{ route('kasir.grooming.index') }}"
               class="sidebar-link {{ request()->routeIs('kasir.grooming.*') ? 'active' : '' }}">
                <i class="bi bi-scissors"></i> Grooming
            </a>
            <a href="{{ route('kasir.pethotel.index') }}"
               class="sidebar-link {{ request()->routeIs('kasir.pethotel.*') ? 'active' : '' }}">
                <i class="bi bi-house-heart"></i> Pet Hotel
            </a>
            <a href="{{ route('kasir.invoice.index') }}"
               class="sidebar-link {{ request()->routeIs('kasir.invoice.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i> Invoice
            </a>
        @else
            <div class="nav-section">Menu</div>
            <a href="{{ route('spv.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('spv.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <div class="nav-section">Laporan</div>
            <a href="{{ route('spv.laporan.harian') }}"
               class="sidebar-link {{ request()->routeIs('spv.laporan.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check"></i> Laporan Harian
            </a>
            <a href="{{ route('spv.rekap.index') }}"
               class="sidebar-link {{ request()->routeIs('spv.rekap.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart"></i> Rekap Transaksi
            </a>
            <a href="{{ route('spv.customer.index') }}"
               class="sidebar-link {{ request()->routeIs('spv.customer.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Data Customer
            </a>
            <a href="{{ route('spv.users.index') }}"
               class="sidebar-link {{ request()->routeIs('spv.users.*') ? 'active' : '' }}">
                <i class="bi bi-person-gear"></i> Kelola User
            </a>
        @endif
    @endauth

    <div class="sidebar-footer">
        <form method="POST" action="{{ route('auth.logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bi bi-box-arrow-left"></i> Keluar
            </button>
        </form>
    </div>
</div>

{{-- MAIN --}}
<div id="main">
    <div id="topbar">
        <h6 class="topbar-title">@yield('page-title', 'Dashboard')</h6>
        <div class="user-chip">
            @auth
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->nama_lengkap, 0, 2)) }}</div>
                <div>
                    <div class="user-name">{{ Auth::user()->nama_lengkap }}</div>
                    <div class="user-role">{{ Auth::user()->role }}</div>
                </div>
            @endauth
        </div>
    </div>

    <div id="content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3 py-2 px-3" style="font-size:0.85rem;">
                <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-3 py-2 px-3" style="font-size:0.85rem;">
                <i class="bi bi-exclamation-circle me-1"></i>{{ session('error') }}
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
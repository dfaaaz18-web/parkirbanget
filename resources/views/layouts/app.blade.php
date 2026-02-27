<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Aplikasi Parkir')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-main: #050510;
            --bg-elevated: rgba(15, 20, 40, 0.85);
            --bg-sidebar: rgba(5, 8, 25, 0.95);
            --accent-blue: #3b82f6;
            --accent-purple: #a855f7;
            --accent-gradient: linear-gradient(135deg, #3b82f6, #8b5cf6);
            --text-primary: #f9fafb;
            --text-muted: #9ca3af;
            --border-soft: rgba(148, 163, 184, 0.25);
            --neon-soft: rgba(129, 140, 248, 0.65);
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            overflow-x: hidden;
            margin: 0;
            min-height: 100vh;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background:
                radial-gradient(circle at top left, rgba(56, 189, 248, 0.12), transparent 50%),
                radial-gradient(circle at bottom right, rgba(168, 85, 247, 0.16), transparent 45%),
                var(--bg-main);
            color: var(--text-primary);
        }

        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: var(--bg-sidebar);
            backdrop-filter: blur(18px);
            border-right: 1px solid rgba(148, 163, 184, 0.25);
            box-shadow: 0 0 25px rgba(15, 23, 42, 0.9);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            z-index: 20;
        }

        .sidebar-brand {
            padding: 1.3rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            border-bottom: 1px solid rgba(148, 163, 184, 0.25);
        }

        .sidebar-logo-img {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            box-shadow:
                0 0 22px rgba(59, 130, 246, 0.8),
                0 0 30px rgba(168, 85, 247, 0.6);
            object-fit: cover;
        }

        .sidebar-title {
            font-weight: 600;
            font-size: 0.98rem;
        }

        .sidebar-subtitle {
            font-size: 0.72rem;
            color: var(--text-muted);
        }

        .sidebar-menu {
            padding: 1rem 0.75rem 1.5rem;
            flex: 1 1 auto;
            overflow-y: auto;
        }

        .sidebar-section-title {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-muted);
            padding: 0 0.75rem;
            margin-bottom: 0.45rem;
        }

        .nav-vertical {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-vertical li + li {
            margin-top: 0.2rem;
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.6rem 0.8rem;
            border-radius: 999px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.18s ease-out;
        }

        .nav-link-custom-icon {
            width: 22px;
            height: 22px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.92rem;
            background: radial-gradient(circle at 30% 0, rgba(129, 140, 248, 0.4), transparent 55%);
            color: var(--text-primary);
        }

        .nav-link-custom span {
            flex: 1;
        }

        .nav-link-custom:hover {
            color: var(--text-primary);
            background: radial-gradient(circle at 10% 0, rgba(56, 189, 248, 0.2), transparent 55%);
            box-shadow: 0 0 14px rgba(56, 189, 248, 0.25);
            transform: translateX(1px);
        }

        .nav-link-active {
            color: var(--text-primary);
            background-image: var(--accent-gradient);
            box-shadow: 0 0 18px rgba(129, 140, 248, 0.55);
        }

        .nav-link-active .nav-link-custom-icon {
            background: transparent;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 0.75rem 1rem 1.2rem;
            border-top: 1px solid rgba(148, 163, 184, 0.25);
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            margin-bottom: 0.6rem;
        }

        .sidebar-user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 999px;
            background: radial-gradient(circle at 30% 0, #3b82f6, #a855f7);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.9rem;
            color: white;
        }

        .sidebar-user-meta {
            line-height: 1.2;
        }

        .sidebar-user-name {
            font-size: 0.86rem;
        }

        .sidebar-user-role {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-muted);
        }

        .sidebar-logout-button {
            width: 100%;
            border-radius: 999px;
            border: 1px solid rgba(248, 113, 113, 0.6);
            color: #fecaca;
            background: rgba(15, 23, 42, 0.9);
            font-size: 0.8rem;
            padding: 0.35rem 0.7rem;
        }

        .sidebar-logout-button:hover {
            background: rgba(248, 113, 113, 0.15);
        }

        .app-main {
            flex: 1;
            width: 100%;
            margin-left: 250px;
            padding: 1.4rem 1.6rem 1.8rem;
            display: flex;
            flex-direction: column;
            gap: 1.1rem;
            height: 100vh;
            overflow-y: auto;
        }

        .app-header {
            border-radius: 18px;
            padding: 0.9rem 1.4rem;
            background-image: radial-gradient(circle at 0 0, rgba(56, 189, 248, 0.35), transparent 55%), var(--accent-gradient);
            box-shadow:
                0 18px 45px rgba(15, 23, 42, 0.8),
                0 0 30px rgba(59, 130, 246, 0.4);
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: white;
        }

        .app-header-title {
            font-size: 1.15rem;
            font-weight: 600;
        }

        .app-header-subtitle {
            font-size: 0.8rem;
            opacity: 0.9;
        }

        .app-header-pill {
            border-radius: 999px;
            padding: 0.3rem 0.9rem;
            background: rgba(15, 23, 42, 0.35);
            border: 1px solid rgba(191, 219, 254, 0.5);
            font-size: 0.78rem;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }

        .app-content-wrapper {
            width: 100%;
            border-radius: 18px;
            background: radial-gradient(circle at top left, rgba(37, 99, 235, 0.08), transparent 55%), rgba(15, 23, 42, 0.9);
            box-shadow:
                0 20px 60px rgba(15, 23, 42, 0.85),
                0 0 35px rgba(79, 70, 229, 0.45);
            border: 1px solid rgba(148, 163, 184, 0.3);
            padding: 1.4rem 1.5rem 1.6rem;
        }

        .card {
            border-radius: 16px;
            border: 1px solid rgba(148, 163, 184, 0.25) !important;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.85), rgba(15, 23, 42, 0.9));
            backdrop-filter: blur(18px);
            box-shadow:
                0 12px 35px rgba(15, 23, 42, 0.9),
                0 0 20px rgba(129, 140, 248, 0.35);
            color: var(--text-primary);
        }

        .card.border-0 {
            border: 1px solid rgba(148, 163, 184, 0.35) !important;
        }

        .table {
            color: var(--text-primary);
            margin-bottom: 0;
        }

        .table thead tr {
            background: radial-gradient(circle at top, rgba(59, 130, 246, 0.35), transparent 55%);
        }

        .table thead th {
            border-bottom-color: rgba(148, 163, 184, 0.45);
            color: #000000; /* teks header tabel hitam */
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .table tbody tr {
            border-color: rgba(55, 65, 81, 0.9);
        }

        .table tbody tr:nth-child(even) {
            background: rgba(15, 23, 42, 0.85);
        }

        .table tbody tr:hover {
            background: radial-gradient(circle at 0 0, rgba(56, 189, 248, 0.12), transparent 55%);
            box-shadow: inset 0 0 0 1px rgba(59, 130, 246, 0.3);
        }

        .table tbody td {
            border-top-color: rgba(55, 65, 81, 0.9);
            font-size: 0.86rem;
        }

        /* Non-form: no text cursor / caret, no select; hanya form yang seperti area ketik */
        .sidebar,
        .sidebar-brand,
        .sidebar-menu,
        .sidebar-footer,
        .app-header,
        .app-content-wrapper,
        .card,
        .table,
        .table thead th,
        .table tbody td {
            user-select: none;
            cursor: default;
        }
        .sidebar a,
        .app-header a,
        .card .btn,
        .card a,
        .table .btn,
        .table a,
        button,
        .btn,
        a[href] {
            cursor: pointer;
            user-select: none;
        }
        input,
        textarea,
        select,
        [contenteditable="true"] {
            cursor: text;
            user-select: text;
        }

        .form-control,
        .form-select {
            background-color: rgba(15, 23, 42, 0.9) !important;
            border-radius: 999px;
            border: 1px solid rgba(148, 163, 184, 0.5);
            color: var(--text-primary) !important;
            caret-color: var(--text-primary);
            font-size: 0.88rem;
        }

        .form-control::placeholder,
        .form-select::placeholder {
            color: var(--text-muted) !important;
            opacity: 0.85;
        }

        input,
        textarea,
        select {
            color: var(--text-primary) !important;
            caret-color: var(--text-primary);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: transparent;
            outline: none;
            box-shadow:
                0 0 0 1px rgba(59, 130, 246, 0.9),
                0 0 0 4px rgba(59, 130, 246, 0.25);
            background: radial-gradient(circle at 0 0, rgba(59, 130, 246, 0.25), transparent 55%), rgba(15, 23, 42, 0.98);
        }

        label.form-label {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-muted);
        }

        /* Label khusus yang ingin dipaksa putih */
        label.form-label.text-white {
            color: #ffffff !important;
        }

        .btn-primary {
            border-radius: 999px;
            border: none;
            background-image: var(--accent-gradient);
            box-shadow:
                0 0 18px rgba(59, 130, 246, 0.7),
                0 0 30px rgba(129, 140, 248, 0.7);
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.16s ease-out;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow:
                0 0 24px rgba(59, 130, 246, 0.9),
                0 0 40px rgba(168, 85, 247, 0.9);
            filter: brightness(1.03);
        }

        .btn-secondary,
        .btn-outline-light,
        .btn-outline-secondary {
            border-radius: 999px;
            font-size: 0.86rem;
        }

        .badge {
            border-radius: 999px;
            padding: 0.28rem 0.7rem;
            font-size: 0.7rem;
        }

        .alert {
            border-radius: 999px;
            border-width: 1px;
            font-size: 0.86rem;
        }

        .alert-success {
            background: rgba(22, 163, 74, 0.15);
            border-color: rgba(74, 222, 128, 0.7);
            color: #bbf7d0;
        }

        .alert-danger {
            background: rgba(185, 28, 28, 0.24);
            border-color: rgba(248, 113, 113, 0.9);
            color: #fee2e2;
        }

        /* --- Pagination tweaks --- */
        .pagination {
            margin-top: 1rem;
            justify-content: center;
        }

        .page-link {
            background-color: transparent;
            border-radius: 999px !important;
            border: 1px solid rgba(148, 163, 184, 0.7);
            color: var(--text-primary);
            font-size: 0.85rem;
            padding: 0.3rem 0.7rem;
        }

        .page-link:hover {
            background: radial-gradient(circle at 0 0, rgba(59, 130, 246, 0.25), transparent 55%);
            color: #e5e7eb;
            border-color: rgba(59, 130, 246, 0.9);
        }

        .page-item.active .page-link {
            background-image: var(--accent-gradient);
            border-color: transparent;
            box-shadow:
                0 0 16px rgba(59, 130, 246, 0.7),
                0 0 28px rgba(129, 140, 248, 0.7);
        }

        /* Sembunyikan panah besar .prev / .next yang tidak diinginkan */
        .prev,
        .next {
            display: none !important;
        }

        .text-muted {
            color: var(--text-muted) !important;
        }

        @media (max-width: 991.98px) {
            .app-shell {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                position: static;
                height: auto;
                border-radius: 0 0 18px 18px;
                margin-bottom: 0.4rem;
            }
            .app-main {
                margin-left: 0;
                padding: 0.8rem 0.9rem 1.4rem;
                height: auto;
                overflow-y: visible;
            }
            .app-content-wrapper {
                padding: 1.1rem 1rem 1.3rem;
            }
        }
    </style>
</head>
<body>
<div class="app-shell">
    @auth
        <aside class="sidebar">
            <div class="sidebar-brand">
                <img src="{{ asset('logo-parkirx.png') }}" alt="ParkirX" class="sidebar-logo-img">
                <div>
                    <div class="sidebar-title">ParkirX Dashboard</div>
                    <div class="sidebar-subtitle text-info">Smart Parking Control</div>
                </div>
            </div>

            <div class="sidebar-menu">
                <div class="sidebar-section-title text-white">Menu</div>
                <ul class="nav-vertical">
                    <li>
                        <a href="{{ route('dashboard') }}"
                           class="nav-link-custom {{ request()->routeIs('dashboard') ? 'nav-link-active' : '' }}">
                            <span class="nav-link-custom-icon">⌂</span>
                            <span class="text-white">Dashboard</span>
                        </a>
                    </li>

                    @if(auth()->user()->role === 'petugas')
                        <li>
                            <a href="{{ route('transaksi.create') }}"
                               class="nav-link-custom {{ request()->routeIs('transaksi.create') ? 'nav-link-active' : '' }}">
                                <span class="nav-link-custom-icon">➕</span>
                                <span class="text-white">Transaksi Masuk</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('transaksi.keluar.form') }}"
                               class="nav-link-custom {{ request()->routeIs('transaksi.keluar.*') ? 'nav-link-active' : '' }}">
                                <span class="nav-link-custom-icon">⏏</span>
                                <span class="text-white">Transaksi Keluar</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('transaksi.index') }}"
                               class="nav-link-custom {{ request()->routeIs('transaksi.index') ? 'nav-link-active' : '' }}">
                                <span class="nav-link-custom-icon">▣</span>
                                <span class="text-white">Riwayat Transaksi</span>
                            </a>
                        </li>
                    @endif

                    @if(auth()->user()->role === 'admin')
                        <li>
                            <a href="{{ route('area.index') }}"
                               class="nav-link-custom {{ request()->routeIs('area.*') ? 'nav-link-active' : '' }}">
                                <span class="nav-link-custom-icon">▤</span>
                                <span class="text-white">Area Parkir</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('tarif.index') }}"
                               class="nav-link-custom {{ request()->routeIs('tarif.*') ? 'nav-link-active' : '' }}">
                                <span class="nav-link-custom-icon">₱</span>
                                <span class="text-white">Tarif Parkir</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('kendaraan.index') }}"
                               class="nav-link-custom {{ request()->routeIs('kendaraan.*') ? 'nav-link-active' : '' }}">
                                <span class="nav-link-custom-icon">🚗</span>
                                <span class="text-white">Data Kendaraan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('users.index') }}"
                               class="nav-link-custom {{ request()->routeIs('users.*') ? 'nav-link-active' : '' }}">
                                <span class="nav-link-custom-icon">👤</span>
                                <span class="text-white">Manajemen User</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('log.index') }}"
                               class="nav-link-custom {{ request()->routeIs('log.*') ? 'nav-link-active' : '' }}">
                                <span class="nav-link-custom-icon">⚡</span>
                                <span class="text-white">Log Aktivitas</span>
                            </a>
                        </li>
                    @endif

                    @if(auth()->user()->role === 'owner')
                        <li>
                            <a href="{{ route('laporan.owner') }}"
                               class="nav-link-custom {{ request()->routeIs('laporan.owner*') ? 'nav-link-active' : '' }}">
                                <span class="nav-link-custom-icon">📊</span>
                                <span class="text-white">Laporan Pendapatan</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>

            <div class="sidebar-footer">
                <div class="sidebar-user">
                    <div class="sidebar-user-avatar">
                        {{ strtoupper(substr(auth()->user()->nama_lengkap, 0, 1)) }}
                    </div>
                    <div class="sidebar-user-meta">
                        <div class="sidebar-user-name">{{ auth()->user()->nama_lengkap }}</div>
                        <div class="sidebar-user-role">{{ strtoupper(auth()->user()->role) }}</div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sidebar-logout-button">
                        Logout
                    </button>
                </form>
            </div>
        </aside>
    @endauth

    <main class="app-main">
       

        <div class="app-content-wrapper">
            @if(session('success'))
                <div class="alert alert-success mb-3">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger mb-3">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger mb-3">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>


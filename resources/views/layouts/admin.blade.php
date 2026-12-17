<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Admin') - SIM-SDMK</title>

    {{-- BOOTSTRAP --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    {{-- FONT --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 250px;
            --navy-dark: #061b3a;
            --navy-mid: #0b2c5c;
            --navy-light: #124482;
            --page-bg: #edf3fa;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--page-bg);
            color: #1e293b;
            margin: 0;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .admin-sidebar {
            width: var(--sidebar-width);
            flex-shrink: 0;
            background: linear-gradient(
                180deg,
                var(--navy-dark),
                var(--navy-mid),
                var(--navy-light)
            );
            color: white;
            display: flex;
            flex-direction: column;
            padding: 22px 14px;
        }

        .admin-brand {
            padding: 10px;
            margin-bottom: 30px;
        }

        .admin-brand h5 {
            font-weight: 700;
            line-height: 1.4;
        }

        .admin-pill {
            padding: 10px;
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 10px;
            text-align: center;
            font-size: 13px;
            font-weight: 600;
        }

        .admin-nav {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .admin-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 15px;
            border-radius: 11px;
            color: #dbeafe;
            text-decoration: none;
            font-size: 14px;
            transition: .2s;
        }

        .admin-link:hover {
            background: rgba(255,255,255,.12);
            color: white;
        }

        .admin-link.active {
            background: #2878e8;
            color: white;
            font-weight: 600;
        }

        .admin-link.disabled-menu {
            opacity: .55;
            cursor: default;
        }

        /* KONTEN UTAMA */
        .admin-main {
            flex: 1;
            min-width: 0;
        }

        /* TOPBAR */
        .admin-topbar {
            background: white;
            padding: 18px 28px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            background: #2878e8;
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 700;
        }

        .admin-content {
            padding: 26px;
        }

        @media (max-width: 991px) {
            .admin-wrapper {
                flex-direction: column;
            }

            .admin-sidebar {
                width: 100%;
            }

            .admin-brand {
                margin-bottom: 12px;
            }

            .admin-content {
                padding: 16px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="admin-wrapper">

    {{-- SIDEBAR ADMIN --}}
    <aside class="admin-sidebar">

        <div class="admin-brand">

            <h5>
                <i class="bi bi-house-gear me-2"></i>
                Delta Home<br>
                Cleaning Madiun
            </h5>

            <div class="admin-pill mt-3">
                SIM-SDMK | Admin
            </div>

        </div>

        {{-- MENU NAVIGASI --}}
        <nav class="admin-nav">

            <a href="{{ route('admin.dashboard') }}"
               class="admin-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                <i class="bi bi-grid-fill"></i>
                Dashboard

            </a>

            {{-- MENU ABSENSI --}}
            <a href="{{ route('admin.absensi.index') }}"
            class="admin-link {{ request()->routeIs('admin.absensi.*') ? 'active' : '' }}">

                <i class="bi bi-calendar-check"></i>
                Absensi
            </a>

            {{-- MENU ORDER --}}
            <a href="{{ route('admin.order.index') }}"
            class="admin-link {{ request()->routeIs('admin.order.*') ? 'active' : '' }}">

                <i class="bi bi-calendar-event"></i>
                Order & Jadwal
            </a>
            {{-- MENU KAS --}}
            <a href="{{ route('admin.kas.index') }}"
            class="admin-link {{ request()->routeIs('admin.kas.*') ? 'active' : '' }}">

                <i class="bi bi-wallet2"></i>
                Kas
            </a>

        </nav>

        {{-- LOGOUT --}}
        <form method="POST"
              action="{{ route('logout') }}"
              class="mt-auto pt-4">

            @csrf

            <button type="submit"
                    class="btn btn-outline-light w-100">

                <i class="bi bi-box-arrow-right me-2"></i>
                Keluar

            </button>

        </form>

    </aside>

    {{-- BAGIAN KANAN --}}
    <div class="admin-main">

        {{-- TOPBAR --}}
        <header class="admin-topbar">

            <div class="fw-bold text-primary">
                <i class="bi bi-speedometer2 me-2"></i>
                SIM-SDMK
            </div>

            <div class="d-flex align-items-center gap-3">

                <div class="text-end">
                    <div class="fw-semibold small">
                        {{ auth()->user()->nama_pengguna ?? 'Admin' }}
                    </div>

                    <div class="text-secondary small">
                        Administrator
                    </div>
                </div>

                <div class="admin-avatar">
                    {{ mb_strtoupper(mb_substr(auth()->user()->nama_pengguna ?? 'A', 0, 1)) }}
                </div>

            </div>

        </header>

        {{-- KONTEN HALAMAN --}}
        <main class="admin-content">

            @yield('content')

        </main>

    </div>

</div>

{{-- JAVASCRIPT --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>

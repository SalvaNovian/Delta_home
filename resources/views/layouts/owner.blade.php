<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Owner') — SIM-SDMK</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 264px;
            --navy-dark: #061b3a;
            --navy-mid: #0b2c5c;
            --navy-light: #124482;
            --accent-blue: #1d8cf8;
            --page-bg: #edf3fa;
            --card-radius: 18px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--page-bg);
            color: #1e293b;
            overflow-x: hidden;
        }

        .app-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(180deg, var(--navy-dark) 0%, var(--navy-mid) 55%, var(--navy-light) 100%);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1040;
            transition: transform 0.25s ease, width 0.25s ease;
        }

        .sidebar.collapsed {
            transform: translateX(-100%);
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }

        .sidebar-brand-title {
            font-size: 0.98rem;
            font-weight: 700;
            line-height: 1.28;
            color: #ffffff;
            letter-spacing: -0.01em;
        }

        .sidebar-pill {
            margin: 0 1.25rem 1.15rem;
            padding: 0.5rem 0.75rem;
            background: rgba(255, 255, 255, 0.09);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 12px;
            text-align: center;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.8px;
            color: #f1f5f9;
        }

        .sidebar-nav {
            padding: 0 0.85rem;
            flex: 1;
            overflow-y: auto;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.7rem 0.95rem;
            margin-bottom: 0.25rem;
            border-radius: 11px;
            color: rgba(255, 255, 255, 0.82);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: background-color 0.2s ease, color 0.2s ease;
            border: none;
            background: transparent;
            width: 100%;
            text-align: left;
        }

        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
        }

        .sidebar-link.active {
            background: linear-gradient(90deg, #2589f5 0%, #3aa0ff 100%);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(35, 137, 245, 0.35);
        }

        .sidebar-link-left {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .sidebar-submenu {
            padding-left: 2.35rem;
            margin-bottom: 0.35rem;
        }

        .sidebar-sublink {
            display: block;
            padding: 0.45rem 0.75rem;
            border-radius: 8px;
            color: rgba(255, 255, 255, 0.72);
            text-decoration: none;
            font-size: 0.84rem;
            transition: color 0.2s ease, background-color 0.2s ease;
        }

        .sidebar-sublink:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.08);
        }

        .sidebar-decor {
            padding: 0.75rem 1rem 0.5rem;
            opacity: 0.92;
            pointer-events: none;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            min-width: 0;
            transition: margin-left 0.25s ease;
        }

        .main-content.expanded {
            margin-left: 0;
        }

        /* Topbar */
        .topbar {
            height: 64px;
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .topbar-btn {
            border: none;
            background: transparent;
            color: #334155;
            font-size: 1.35rem;
            padding: 0.35rem 0.5rem;
            border-radius: 10px;
            transition: background-color 0.2s;
        }

        .topbar-btn:hover {
            background-color: #f1f5f9;
        }

        .avatar-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 1035;
        }

        .sidebar-backdrop.show {
            display: block;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.mobile-open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0 !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="app-wrapper">
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="44" height="44" rx="12" fill="rgba(255,255,255,0.1)"/>
                    <path d="M22 8L8 19.5H12.5V34H31.5V19.5H36L22 8Z" stroke="#FFFFFF" stroke-width="2.2" stroke-linejoin="round"/>
                    <path d="M18 25.5L25.5 18M23.5 26.5L28 22" stroke="#60A5FA" stroke-width="2.2" stroke-linecap="round"/>
                    <circle cx="13" cy="12" r="1.5" fill="#93C5FD"/>
                    <circle cx="32" cy="11" r="1.3" fill="#93C5FD"/>
                </svg>
                <div class="sidebar-brand-title">
                    Delta Home<br>Cleaning Madiun
                </div>
            </div>

            <div class="sidebar-pill">SIM-SDMK</div>

            <nav class="sidebar-nav">
                <a href="{{ route('owner.dashboard') }}" class="sidebar-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
                    <span class="sidebar-link-left">
                        <i class="bi bi-house-door-fill"></i>
                        <span>Dashboard</span>
                    </span>
                </a>

                
                {{-- MENU DATA MASTER --}}
                <button
                    class="sidebar-link {{ request()->routeIs('owner.data-master', 'owner.karyawan.*', 'owner.layanan.*') ? 'active' : '' }}"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menuDataMaster"
                    aria-expanded="{{ request()->routeIs('owner.data-master', 'owner.karyawan.*', 'owner.layanan.*') ? 'true' : 'false' }}"
                >
                    <span class="sidebar-link-left">
                        <i class="bi bi-database"></i>
                        <span>Data Master</span>
                    </span>

                    <i class="bi bi-chevron-down small"></i>
                </button>
                <div
                    class="collapse sidebar-submenu {{ request()->routeIs('owner.data-master', 'owner.karyawan.*', 'owner.layanan.*') ? 'show' : '' }}"
                    id="menuDataMaster"
                >
                    {{-- DATA KARYAWAN --}}
                    <a
                        href="{{ route('owner.data-master') }}"
                        class="sidebar-sublink {{ request()->routeIs('owner.data-master', 'owner.karyawan.*') ? 'text-white fw-semibold' : '' }}"
                    >
                        Data Karyawan
                    </a>

                    {{-- DATA LAYANAN --}}
                    <a
                        href="{{ route('owner.layanan.index') }}"
                        class="sidebar-sublink {{ request()->routeIs('owner.layanan.*') ? 'text-white fw-semibold' : '' }}"
                    >
                        Data Layanan
                    </a>
                </div>
                <a href="{{ route('owner.penggajian.index') }}"
                   class="sidebar-link {{ request()->routeIs('owner.penggajian.*') ? 'active' : '' }}">
                    <span class="sidebar-link-left">
                        <i class="bi bi-people"></i>
                        <span>Penggajian</span>
                    </span>
                </a>

                
                <a href="{{ route('owner.buku-kas.index') }}"
                class="sidebar-link {{ request()->routeIs('owner.buku-kas.*') ? 'active' : '' }}">
                    <span class="sidebar-link-left">
                        <i class="bi bi-wallet2"></i>
                        <span>Buku Kas &amp; Laporan</span>
                    </span>
                </a>
          
                <a href="{{ route('owner.akun.index') }}"
                class="sidebar-link {{ request()->routeIs('owner.akun.*') ? 'active' : '' }}">

                    <span class="sidebar-link-left">
                        <i class="bi bi-person-gear"></i>
                        <span>Kelola Akun</span>
                    </span>

                </a>

                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="sidebar-link text-danger-emphasis" style="color: #fca5a5;">
                        <span class="sidebar-link-left">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Logout</span>
                        </span>
                    </button>
                </form>
            </nav>

            <!-- Dekorasi Perlengkapan Kebersihan -->
            <div class="sidebar-decor text-center">
                <svg width="170" height="72" viewBox="0 0 170 72" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="20" y="32" width="42" height="34" rx="6" fill="#60A5FA" fill-opacity="0.35" stroke="#93C5FD" stroke-width="1.8"/>
                    <path d="M16 32H66" stroke="#BFDBFE" stroke-width="2.5" stroke-linecap="round"/>
                    <circle cx="34" cy="24" r="5" fill="#E0F2FE" fill-opacity="0.7"/>
                    <circle cx="44" cy="22" r="6" fill="#E0F2FE" fill-opacity="0.8"/>
                    <circle cx="52" cy="26" r="4" fill="#E0F2FE" fill-opacity="0.65"/>
                    <rect x="78" y="26" width="22" height="40" rx="5" fill="#93C5FD" fill-opacity="0.4" stroke="#BFDBFE" stroke-width="1.6"/>
                    <path d="M84 26V18H98L102 22" stroke="#E0F2FE" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="112" y="42" width="38" height="8" rx="4" fill="#E0F2FE" fill-opacity="0.75"/>
                    <rect x="112" y="52" width="38" height="8" rx="4" fill="#BAE6FD" fill-opacity="0.65"/>
                </svg>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="main-content" id="mainContent">
            <!-- Topbar -->
            <header class="topbar">
                <button class="topbar-btn" id="sidebarToggle" type="button" aria-label="Toggle Sidebar">
                    <i class="bi bi-list"></i>
                </button>

                <div class="d-flex align-items-center gap-3">
                    <button class="topbar-btn position-relative" type="button" aria-label="Notifikasi" title="Tidak ada notifikasi baru">
                        <i class="bi bi-bell"></i>
                    </button>

                    <div class="dropdown">
                        <button class="btn btn-light bg-transparent border-0 d-flex align-items-center gap-2 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="avatar-circle">
                                {{ mb_strtoupper(mb_substr(auth()->user()->nama_pengguna ?? 'O', 0, 1)) }}
                            </span>
                            <span class="fw-semibold text-dark small d-none d-sm-inline">
                                {{ auth()->user()->nama_pengguna ?? 'Owner' }}
                            </span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                            <li class="px-3 py-2 border-bottom">
                                <div class="fw-semibold small">{{ auth()->user()->nama_pengguna }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Role: {{ auth()->user()->role }}</div>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger small py-2">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <main class="p-3 p-md-4">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            const backdrop = document.getElementById('sidebarBackdrop');
            const toggleBtn = document.getElementById('sidebarToggle');

            toggleBtn.addEventListener('click', function () {
                if (window.innerWidth < 992) {
                    sidebar.classList.toggle('mobile-open');
                    backdrop.classList.toggle('show');
                } else {
                    sidebar.classList.toggle('collapsed');
                    mainContent.classList.toggle('expanded');
                }
            });

            backdrop.addEventListener('click', function () {
                sidebar.classList.remove('mobile-open');
                backdrop.classList.remove('show');
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
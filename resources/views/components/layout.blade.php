<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <script>
        (function () {
            try {
                @if (session('just_logged_in'))
                    sessionStorage.setItem('sipma_tab_active', '1');
                @else
                    if (!sessionStorage.getItem('sipma_tab_active')) {
                        if (document.referrer && document.referrer.indexOf(window.location.origin) === 0) {
                            sessionStorage.setItem('sipma_tab_active', '1');
                        } else {
                            window.location.replace(@json(route('session.tab.logout')));
                        }
                    }
                @endif
            } catch (e) {}
        })();
    </script>
    <script>
        (function () {
            const mobileUserAgent = /Android|iPhone|iPad|iPod|Mobile/i.test(navigator.userAgent);
            const mobilePlatform = /Android|iPhone|iPad/i.test(navigator.userAgentData?.platform || navigator.platform || '');
            const hasTouch = navigator.maxTouchPoints > 0 || 'ontouchstart' in window;
            const compactTouchScreen = hasTouch
                && Math.max(window.screen.width, window.screen.height) <= 1200;
            if (mobileUserAgent || mobilePlatform || compactTouchScreen) {
                document.documentElement.classList.add('sipma-mobile-device');
            }
        })();
    </script>
    <title>{{ $title ?? 'SIPMA | Sistem Pendataan Pelanggaran Mahasiswa' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=20261027-3">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=20261027-3">
    
    <!-- FontAwesome & Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/custom-app.css') }}?v=20261028-mobile-profile-match-1" rel="stylesheet">

    <!-- Chart.js for Dashboards (Local Bundle, Fast & Offline-Safe) -->
    <script src="{{ asset('vendor/chart.js/chart.umd.js') }}"></script>
    <script>
        // Setel animasi segera setelah Chart.js dimuat, sebelum script dashboard membuat grafik.
        if (window.Chart && Chart.defaults) {
            Chart.defaults.animation.duration = 1400;
            Chart.defaults.animation.easing = 'easeOutQuart';
            Chart.defaults.resizeDelay = 250;

            // 1. Diagram Batang (Bar Chart): tumbuh dari bawah untuk vertikal, muncul dari samping untuk horizontal
            if (Chart.overrides && Chart.overrides.bar) {
                Chart.overrides.bar.animations = {
                    x: {
                        type: 'number',
                        easing: 'easeOutQuart',
                        duration: 1400,
                        from: function(ctx) {
                            if (ctx.type === 'data' && ctx.chart && ctx.chart.options && ctx.chart.options.indexAxis === 'y' && ctx.chart.scales && ctx.chart.scales.x) {
                                return ctx.chart.scales.x.getPixelForValue(0);
                            }
                        },
                        delay: function(ctx) {
                            if (ctx.type === 'data' && ctx.mode === 'default' && ctx.dataIndex !== undefined) {
                                return ctx.dataIndex * 80;
                            }
                            return 0;
                        }
                    },
                    y: {
                        type: 'number',
                        easing: 'easeOutQuart',
                        duration: 1400,
                        from: function(ctx) {
                            if (ctx.type === 'data' && ctx.chart && ctx.chart.options && ctx.chart.options.indexAxis !== 'y' && ctx.chart.scales && ctx.chart.scales.y) {
                                return ctx.chart.scales.y.getPixelForValue(0);
                            }
                        },
                        delay: function(ctx) {
                            if (ctx.type === 'data' && ctx.mode === 'default' && ctx.dataIndex !== undefined) {
                                return ctx.dataIndex * 80;
                            }
                            return 0;
                        }
                    }
                };
            }

            // 2. Diagram Donut & Pie: berputar melingkar (animateRotate)
            if (Chart.overrides && Chart.overrides.doughnut) {
                Chart.overrides.doughnut.animation = {
                    animateRotate: true,
                    animateScale: false,
                    duration: 1500,
                    easing: 'easeOutQuart'
                };
            }
            if (Chart.overrides && Chart.overrides.pie) {
                Chart.overrides.pie.animation = {
                    animateRotate: true,
                    animateScale: false,
                    duration: 1500,
                    easing: 'easeOutQuart'
                };
            }
        }
    </script>

    <style>
        :root {
            --sipma-teal: #0d9488;
            --sipma-teal-dark: #0f766e;
            --sipma-teal-light: #14b8a6;
            --sipma-sidebar-bg: #134e4a;
            --sipma-sidebar-hover: rgba(255,255,255,0.08);
            --sipma-sidebar-active: #0d9488;
        }

        /* ── Layout: fixed sidebar, scrollable content ── */
        html, body { margin: 0; padding: 0; height: 100%; }
        body { overflow: hidden; }

        #wrapper {
            display: flex;
            width: 100%;
            height: 100vh;
            overflow: hidden;
        }

        /* ── Sidebar ── */
        #accordionSidebar {
            width: 260px;
            min-width: 260px;
            height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            background-color: #134e4a !important;
            background-image: none !important;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            scrollbar-width: none;
        }
        #accordionSidebar::-webkit-scrollbar { display: none; }
        #accordionSidebar .sidebar-spacer { flex: 1 1 auto; min-height: 16px; }
        #accordionSidebar .sidebar-user-panel {
            margin: 12px 8px 14px;
            padding: 10px 8px;
            border-radius: 9px;
            background: rgba(255,255,255,0.06);
            color: #fff;
            width: calc(100% - 16px);
            box-sizing: border-box;
        }
        #accordionSidebar .sidebar-user-name { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        #accordionSidebar .sidebar-logout { color: #fecaca !important; }
        #accordionSidebar .sidebar-user-email { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        #accordionSidebar .sidebar-user-avatar { width: 30px; height: 30px; border-radius: 50%; background: #0d9488; color: #fff; font-size: 0.8rem; font-weight: 700; }
        #accordionSidebar .sidebar-logout { min-height: 32px; border: 1px solid rgba(248,113,113,0.35); border-radius: 7px; justify-content: center !important; font-size: 0.78rem !important; }
        #accordionSidebar .sidebar-logout:hover { background: rgba(248,113,113,0.12) !important; color: #fff !important; }

        /* Collapsed sidebar: completely hidden */
        #accordionSidebar.toggled {
            width: 0 !important;
            min-width: 0 !important;
            max-width: 0 !important;
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
            opacity: 0 !important;
            visibility: hidden !important;
            overflow: hidden !important;
        }
        #accordionSidebar.toggled .sidebar-user-panel { display: none; }

        /* Sidebar toggle button floating round circle */
        #sidebarCollapseBtn {
            position: fixed;
            top: 50%;
            left: 242px;
            z-index: 1030;
            width: 36px;
            height: 36px;
            background: #1e293b;
            border: 1.5px solid rgba(255, 255, 255, 0.25);
            border-radius: 50%;
            color: #ffffff;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            transform: translate(-50%, -50%);
        }
        #mobileSidebarToggle {
            display: none;
            position: fixed;
            top: 12px;
            left: 12px;
            z-index: 1030;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #134e4a;
            color: #fff !important;
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.2);
        }
        @media (max-width: 767.98px) {
            #mobileSidebarToggle { display: inline-flex; align-items: center; justify-content: center; }
        }
        #sidebarCollapseBtn:hover {
            background: #0d9488;
            color: #ffffff;
            transform: translate(-50%, -50%) scale(1.08);
            box-shadow: 0 4px 16px rgba(13, 148, 136, 0.45);
        }
        #sidebarCollapseBtn.collapsed {
            left: 18px;
            background: #134e4a;
            border-color: rgba(255, 255, 255, 0.3);
        }
        #sidebarCollapseBtn.collapsed:hover { transform: translate(-50%, -50%) scale(1.08); }
        #sidebarCollapseBtn i {
            font-size: 0.85rem;
            transition: transform 0.25s ease;
        }
        #sidebarCollapseBtn.collapsed i {
            transform: rotate(180deg);
        }

        /* ── Sidebar Nav Items ── */
        .sidebar .nav-item .nav-link {
            padding: 11px 14px !important;
            font-weight: 500 !important;
            font-size: 0.88rem !important;
            border-radius: 8px !important;
            margin: 2px 8px !important;
            transition: all 0.15s ease !important;
            display: flex !important;
            align-items: center !important;
            color: #99f6e4 !important;
            white-space: normal;
            line-height: 1.3;
            width: calc(100% - 16px) !important;
        }
        .sidebar .nav-item .nav-link span { min-width: 0; overflow-wrap: anywhere; }
        .sidebar .nav-item .nav-link i {
            margin-right: 10px !important;
            font-size: 0.95rem !important;
            width: 20px !important;
            text-align: center !important;
            flex-shrink: 0;
        }
        .sidebar .nav-item .nav-link:hover {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.1) !important;
        }
        .sidebar .nav-item.active .nav-link {
            color: #ffffff !important;
            background-color: var(--sipma-teal) !important;
            font-weight: 600 !important;
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.35) !important;
        }
        .sidebar .nav-item.active .nav-link i {
            color: #ffffff !important;
        }
        .sidebar-heading {
            font-size: 0.68rem !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.8px !important;
            color: #5eead4 !important;
            padding: 14px 16px 4px 16px !important;
            line-height: 1.35;
        }
        .sidebar-divider {
            border-top: 1px solid rgba(255, 255, 255, 0.1) !important;
            margin: 8px 10px !important;
        }
        #accordionSidebar .nav-item form { width: 100%; }
        #accordionSidebar .sidebar-brand { min-width: 0; padding-left: 12px !important; padding-right: 12px !important; }
        #accordionSidebar .sidebar-brand-text { min-width: 0; }
        #accordionSidebar .sidebar-brand-text > div:last-child { overflow-wrap: anywhere; }

        /* ── Content Wrapper ── */
        #content-wrapper {
            flex: 1 1 0%;
            min-width: 0;
            height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            background-color: #f1f5f9;
            transition: margin-left 0.25s ease;
        }

        /* ── Topbar (admin) ── */
        .admin-topbar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 24px;
            min-height: 0;
            flex-shrink: 0;
        }

        /* ── Main content padding ── */
        #main-content {
            flex: 1;
            padding: 12px 24px 32px;
        }
        @media (max-width: 767.98px) {
            #main-content { padding: 10px 14px 28px; }
        }

        /* ── Full width topbar layout (Mahasiswa, Wadek3, Dekan) ── */
        body.is-topbar-only #wrapper {
            display: block;
            height: auto;
            min-height: 100vh;
            overflow: visible;
        }
        body.is-topbar-only #content-wrapper {
            min-height: 100vh;
            height: auto;
            overflow-y: visible;
            overflow-x: hidden;
        }
        body.is-topbar-only {
            height: auto;
            min-height: 100%;
            overflow-y: auto;
            overflow-x: hidden;
        }
        body.is-topbar-only .topbar {
            border-bottom: 1px solid #e2e8f0;
        }

        /* ── Banner alur: teal color ── */
        .sop-banner {
            background: linear-gradient(135deg, #134e4a 0%, #0f766e 55%, #0d9488 100%) !important;
            border-radius: 16px;
        }

        /* ── Sidebar active link: teal override ── */
        .border-left-primary { border-left: 4px solid #0d9488 !important; }
        .text-primary { color: #0d9488 !important; }
        .btn-primary, .badge-primary { background-color: #0d9488 !important; border-color: #0d9488 !important; }
        .border-left-info { border-left: 4px solid #0891b2 !important; }

        /* ── Chart expand modal overlay ── */
        #chartModal, #warekChartModal {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            z-index: 999999 !important;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.28s cubic-bezier(0.16, 1, 0.3, 1);
        }
        #chartModal.open, #warekChartModal.open {
            display: flex !important;
            opacity: 1;
            animation: sipmaModalBackdropFadeIn 0.28s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        #chartModal.closing, #warekChartModal.closing {
            animation: sipmaModalBackdropFadeOut 0.22s ease-in forwards;
        }
        #chartModal .chart-modal-box, #warekChartModal > div {
            background: #ffffff;
            border-radius: 20px;
            padding: 28px;
            width: 92vw;
            max-width: 1100px;
            max-height: 88vh;
            overflow-y: auto;
            position: relative;
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.55), 0 0 1px rgba(0,0,0,0.2);
            transform: translateY(18px);
            opacity: 0;
            transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.25s ease;
        }
        #chartModal.open .chart-modal-box, #warekChartModal.open > div {
            transform: translateY(0);
            opacity: 1;
            animation: sipmaModalSlideIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        #chartModal.closing .chart-modal-box, #warekChartModal.closing > div {
            animation: sipmaModalSlideOut 0.2s cubic-bezier(0.4, 0, 1, 1) forwards;
        }
        /* warekDeptModal: position:absolute di dalam card rekapitulasi — handle via inline style */
        #warekDeptModal { opacity: 1 !important; transition: none !important; }

        /* Ensure Bootstrap modals stay on top of backdrop and never get trapped */
        .modal-backdrop { z-index: 1040 !important; }
        .modal { z-index: 1050 !important; }

        @keyframes sipmaModalBackdropFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes sipmaModalBackdropFadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
        @keyframes sipmaModalSlideIn {
            0% {
                opacity: 0;
                transform: translateY(22px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes sipmaModalSlideOut {
            0% {
                opacity: 1;
                transform: translateY(0);
            }
            100% {
                opacity: 0;
                transform: translateY(18px);
            }
        }
        #chartModal .close-modal-btn {
            position: absolute;
            top: 16px; right: 16px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 50%;
            width: 36px; height: 36px;
            cursor: pointer;
            font-size: 1rem;
            color: #334155;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        #chartModal .close-modal-btn:hover { 
            background: #ef4444; 
            color: #ffffff;
            border-color: #ef4444;
        }
        .chart-expandable { cursor: pointer; position: relative; }
        .chart-expandable::after {
            content: '\f065';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            top: 8px; right: 8px;
            background: rgba(13,148,136,0.12);
            color: #0d9488;
            width: 28px; height: 28px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            opacity: 0;
            transition: opacity 0.2s;
        }
        .chart-expandable:hover::after { opacity: 1; }
    </style>
</head>
<body id="page-top" class="@auth{{ (auth()->user()->isMahasiswa() || auth()->user()->isWadek3() || auth()->user()->isDekan() || auth()->user()->isWarek()) ? ' is-topbar-only' : '' }}@endauth">
    <div id="wrapper">

        <!-- ── Sidebar Navigation (Kemahasiswaan, Kajur, Warek) ── -->
        @auth
        @if(!auth()->user()->isMahasiswa() && !auth()->user()->isWadek3() && !auth()->user()->isDekan() && !auth()->user()->isWarek())
        @php
            $dashboardRoute = match(auth()->user()->role) {
                'kemahasiswaan', 'admin' => route('kemahasiswaan.dashboard'),
                'kajur', 'kaprodi' => route('kajur.dashboard'),
                'dekan' => route('dekan.dashboard'),
                'wadek3' => route('wadek3.dashboard'),
                'warek' => route('warek.dashboard'),
                default => route('dashboard'),
            };
        @endphp

        <!-- Sidebar Collapse Button -->
        <button id="sidebarCollapseBtn" title="Toggle Sidebar">
            <i class="fas fa-chevron-left"></i>
        </button>

        <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center py-3" href="{{ $dashboardRoute }}" aria-label="SIPMA — Sistem Pendataan Pelanggaran Mahasiswa">
                <img src="{{ asset('img/sipma-logo-horizontal.png') }}?v=20261103-1" alt="SIPMA — Sistem Pendataan Pelanggaran Mahasiswa" style="display:block;width:100%;max-width:190px;height:auto;max-height:72px;object-fit:contain;">
            </a>

            <hr class="sidebar-divider my-0">

            <li class="nav-item {{ request()->routeIs('*.dashboard') || request()->routeIs('dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ $dashboardRoute }}">
                    <i class="fas fa-home"></i>
                    <span>
                        @if(auth()->user()->isKemahasiswaan())
                            Dashboard Admin
                        @elseif(auth()->user()->isKajur())
                            Dashboard Kajur
                        @else
                            Dashboard Wakil Rektor
                        @endif
                    </span>
                </a>
            </li>

            <hr class="sidebar-divider">
            <div class="sidebar-heading">Menu Kasus & Pelaporan</div>

            @php
                if (auth()->user()->isKajur()) {
                    $isInboxActive = request()->routeIs('reports.inbox') || (request()->routeIs('reports.show') && isset($report) && $report->status === 'dikonfirmasi');
                    $isHistoryActive = request()->routeIs('reports.history') || (request()->routeIs('reports.show') && isset($report) && $report->status !== 'dikonfirmasi');
                } else {
                    $isInboxActive = request()->routeIs('reports.inbox') || (request()->routeIs('reports.show') && isset($report) && in_array($report->status, ['pending', 'dilaporkan']));
                    $isHistoryActive = request()->routeIs('reports.history') || (auth()->user()->isKemahasiswaan() && request()->routeIs('reports.index')) || (request()->routeIs('reports.show') && (!isset($report) || !in_array($report->status, ['pending', 'dilaporkan'])));
                }
            @endphp

            @if(auth()->user()->isKemahasiswaan() || auth()->user()->isKajur())
            <li class="nav-item {{ request()->routeIs('reports.create') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('reports.create') }}">
                    <i class="fas fa-paper-plane text-success"></i>
                    <span>Form Pelaporan</span>
                </a>
            </li>
            @endif

            @if(auth()->user()->isKemahasiswaan() || auth()->user()->isKajur())
            <li class="nav-item {{ $isInboxActive ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('reports.inbox') }}">
                    <i class="fas fa-inbox text-warning"></i>
                    <span>Inbox Laporan</span>
                </a>
            </li>
            <li class="nav-item {{ $isHistoryActive ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('reports.history') }}">
                    <i class="fas fa-history text-info"></i>
                    <span>Riwayat Laporan</span>
                </a>
            </li>
            @else
            <li class="nav-item {{ request()->routeIs('reports.index') || request()->routeIs('reports.show') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('reports.index') }}">
                    <i class="fas fa-clipboard-list text-info"></i>
                    <span>Rekapitulasi Pelanggaran</span>
                </a>
            </li>
            @endif

            @if(auth()->user()->isKemahasiswaan())
            <hr class="sidebar-divider">
            <div class="sidebar-heading">Akun</div>
            <li class="nav-item {{ request()->routeIs('kemahasiswaan.accounts.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('kemahasiswaan.accounts.index') }}">
                    <i class="fas fa-users-cog text-primary"></i>
                    <span>Kelola Akun</span>
                </a>
            </li>
            @endif

            @if(auth()->user()->isKemahasiswaan() || auth()->user()->isWarek() || auth()->user()->isKajur())
            <hr class="sidebar-divider">
            <div class="sidebar-heading">Ekspor & Rekapitulasi</div>

            <li class="nav-item {{ request()->routeIs('reports.export.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('reports.export.excel') }}">
                    <i class="fas fa-file-excel text-success"></i>
                    <span>Ekspor Data Excel</span>
                </a>
            </li>
            @endif

            <div class="sidebar-spacer"></div>
            <li class="sidebar-user-panel list-unstyled">
                <div class="d-flex align-items-center mb-2 px-1">
                    <div class="sidebar-user-avatar d-flex align-items-center justify-content-center mr-2 flex-shrink-0">
                        @if (auth()->user()->display_name !== '')
                            {{ mb_strtoupper(mb_substr(auth()->user()->display_name, 0, 1)) }}
                        @else
                            <i class="fas fa-user" aria-hidden="true"></i>
                        @endif
                    </div>
                    <div class="min-w-0" style="min-width: 0;">
                        @if (auth()->user()->isKemahasiswaan())
                            <div class="d-flex align-items-center" style="gap:5px;">
                                <div class="sidebar-user-name font-weight-bold text-truncate" style="font-size: 0.7rem;">{{ auth()->user()->display_name }}</div>
                                <button type="button" class="btn btn-link p-0 text-white-50" style="font-size:.62rem;line-height:1;" data-toggle="modal" data-target="#editOwnNameModal" title="Edit nama" aria-label="Edit nama Kemahasiswaan"><i class="fas fa-pencil-alt"></i></button>
                            </div>
                            <div class="sidebar-user-email" style="font-size: 0.62rem; color: #99f6e4;">{{ auth()->user()->username }}</div>
                        @elseif (auth()->user()->isKajur())
                            <div class="d-flex align-items-center" style="gap:5px;">
                                <div class="sidebar-user-name font-weight-bold text-truncate" style="font-size: 0.7rem;">{{ auth()->user()->display_name }}</div>
                                <button type="button" class="btn btn-link p-0 text-white-50" style="font-size:.62rem;line-height:1;" data-toggle="modal" data-target="#editOwnNameModal" title="Edit nama" aria-label="Edit nama Ketua Jurusan"><i class="fas fa-pencil-alt"></i></button>
                            </div>
                            <div class="sidebar-user-email" style="font-size: 0.62rem; color: #99f6e4;">{{ auth()->user()->username }}</div>
                        @else
                            <div class="sidebar-user-name font-weight-bold" style="font-size: 0.7rem;">{{ auth()->user()->display_name }}</div>
                            <div class="sidebar-user-email" style="font-size: 0.62rem; color: #99f6e4;">{{ auth()->user()->email }}</div>
                        @endif
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mb-0">
                    @csrf
                    <button type="submit" class="nav-link btn btn-link w-100 sidebar-logout px-2 py-1">
                        <i class="fas fa-sign-out-alt"></i><span>Keluar</span>
                    </button>
                </form>
            </li>
        </ul>
        <nav class="sipma-mobile-nav" aria-label="Navigasi utama">
            <a class="sipma-mobile-nav-item {{ request()->routeIs('*.dashboard') || request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ $dashboardRoute }}">
                <i class="fas fa-home" aria-hidden="true"></i><span>Beranda</span>
            </a>
            @if(auth()->user()->isKemahasiswaan() || auth()->user()->isKajur())
            <a class="sipma-mobile-nav-item {{ request()->routeIs('reports.create') ? 'active' : '' }}" href="{{ route('reports.create') }}">
                <i class="fas fa-paper-plane" aria-hidden="true"></i><span>Pelaporan</span>
            </a>
            @endif
            @if(auth()->user()->isKemahasiswaan() || auth()->user()->isKajur())
            <a class="sipma-mobile-nav-item {{ $isInboxActive ? 'active' : '' }}" href="{{ route('reports.inbox') }}">
                <i class="fas fa-inbox" aria-hidden="true"></i><span>Inbox Laporan</span>
            </a>
            <a class="sipma-mobile-nav-item {{ $isHistoryActive ? 'active' : '' }}" href="{{ route('reports.history') }}">
                <i class="fas fa-history" aria-hidden="true"></i><span>Riwayat</span>
            </a>
            @else
            <a class="sipma-mobile-nav-item {{ request()->routeIs('reports.index') || request()->routeIs('reports.show') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                <i class="fas fa-chart-bar" aria-hidden="true"></i><span>Rekap</span>
            </a>
            @endif
            @if(auth()->user()->isKemahasiswaan())
            <a class="sipma-mobile-nav-item {{ request()->routeIs('kemahasiswaan.accounts.*') ? 'active' : '' }}" href="{{ route('kemahasiswaan.accounts.index') }}">
                <i class="fas fa-users-cog" aria-hidden="true"></i><span>Akun</span>
            </a>
            @endif
        </nav>
        @endif
        @endauth
        <!-- End Sidebar -->

        @auth
            @if (auth()->user()->isKemahasiswaan() || auth()->user()->isKajur())
                <div class="modal fade" id="editOwnNameModal" tabindex="-1" role="dialog" aria-labelledby="editOwnNameTitle" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <form method="POST" action="{{ auth()->user()->isKajur() ? route('kajur.profile.name.update') : route('kemahasiswaan.profile.name.update') }}" class="modal-content border-0 shadow-lg" style="border-radius:16px;overflow:hidden;">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="profile_name_form" value="1">
                            <div class="modal-header text-white border-0" style="background:linear-gradient(110deg,#134e4a,#0d9488);">
                                <div>
                                    <h5 class="modal-title font-weight-bold mb-1" id="editOwnNameTitle"><i class="fas fa-user-edit mr-2"></i>Edit Nama</h5>
                                    <small class="text-white-50">Ubah nama yang tampil di profil Anda.</small>
                                </div>
                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                            </div>
                            <div class="modal-body p-4">
                                <label for="profileDisplayName" class="font-weight-bold">Nama</label>
                                <input type="text" id="profileDisplayName" name="name" value="{{ old('profile_name_form') ? old('name') : auth()->user()->clean_name }}" class="form-control @error('name') is-invalid @enderror" maxlength="100" required placeholder="Masukkan nama">
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="modal-footer bg-light border-0">
                                <button type="button" class="btn btn-light font-weight-bold" data-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary font-weight-bold px-4"><i class="fas fa-save mr-1"></i>Simpan Nama</button>
                            </div>
                        </form>
                    </div>
                </div>
                @if (old('profile_name_form'))
                    <script>document.addEventListener('DOMContentLoaded', function () { $('#editOwnNameModal').modal('show'); });</script>
                @endif
            @endif
        @endauth

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

    @auth
            @if(auth()->user()->isMahasiswa())
            <!-- ── Topbar Mahasiswa ── -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar static-top shadow-sm px-3 px-sm-4 justify-content-between" style="border-bottom: 1px solid #e2e8f0;">
                <div class="d-flex align-items-center">
                    <a href="{{ route('mahasiswa.dashboard') }}" class="d-flex align-items-center text-decoration-none">
                        <img src="{{ asset('img/sipma-logo-horizontal.png') }}?v=20261027-1" alt="SIPMA — Sistem Pendataan Pelanggaran Mahasiswa" style="display:block;width:125px;height:auto;object-fit:contain;">
                    </a>
                </div>
                <div class="d-flex align-items-center">
                    <div class="text-right mr-3">
                        <div class="font-weight-bold text-dark small" style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ auth()->user()->display_name }}</div>
                        <div class="text-xs text-muted font-weight-bold">{{ auth()->user()->nim ?? auth()->user()->student?->nim ?? '' }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="mb-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger font-weight-bold rounded-pill px-3 shadow-sm d-flex align-items-center" style="border-color: #fca5a5; color: #ef4444;" title="Keluar">
                            <i class="fas fa-sign-out-alt mr-1"></i> Keluar
                        </button>
                    </form>
                </div>
            </nav>
            @elseif(auth()->user()->isWadek3() || auth()->user()->isDekan() || auth()->user()->isWarek())
            <!-- ── Topbar pimpinan (Dekan, Wadek III, Warek) ── -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar static-top shadow-sm px-3 px-sm-4 justify-content-between" style="border-bottom: 1px solid #e2e8f0; height: 68px;">
                <!-- Kiri: Logo SIPMA & Judul "Dashboard Monitoring" -->
                <div class="d-flex align-items-center">
                    <a href="{{ auth()->user()->isWadek3() ? route('wadek3.dashboard') : (auth()->user()->isWarek() ? route('warek.dashboard') : route('dekan.dashboard')) }}" class="d-flex align-items-center text-decoration-none">
                        <img src="{{ asset('img/sipma-logo-horizontal.png') }}?v=20261027-1" alt="SIPMA — Sistem Pendataan Pelanggaran Mahasiswa" style="display:block;width:125px;height:auto;object-fit:contain;">
                    </a>
                </div>

                <!-- Kanan: Jabatan + Tombol Logout -->
                <div class="d-flex align-items-center" style="gap: 12px;">
                    <div class="d-none d-sm-block text-right">
                        <div class="font-weight-bold text-dark small" style="max-width: 240px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; line-height: 1.2;">
                            {{ auth()->user()->isWadek3() ? 'Wakil Dekan III' : (auth()->user()->isWarek() ? 'Wakil Rektor III' : 'Dekan') }}
                        </div>
                        <div class="text-xs font-weight-bold" style="color: #0d9488; line-height: 1.2;">
                            {{ auth()->user()->isWarek() ? 'Universitas' : \App\Http\Controllers\ReportController::facultyDisplayName(auth()->user()->faculty ?? 'Fakultas') }}
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="mb-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger font-weight-bold rounded-pill px-3 py-1.5 shadow-sm d-flex align-items-center" style="border-color: #fca5a5; color: #ef4444; font-size: 0.82rem;" title="Keluar dari Sistem">
                            <i class="fas fa-sign-out-alt mr-1"></i> Keluar
                        </button>
                    </form>
                </div>
            </nav>
            @else
            <!-- Header ringkas untuk pengguna sidebar pada layar ponsel. -->
            <nav class="sipma-app-topbar" aria-label="Header akun">
                <a href="{{ $dashboardRoute }}" class="sipma-app-brand" aria-label="SIPMA — Beranda">
                    <img src="{{ asset('img/sipma-logo-horizontal.png') }}?v=20261027-1" alt="SIPMA">
                </a>
                <div class="sipma-app-account">
                    <div class="sipma-app-account-name" title="{{ auth()->user()->display_name }}">
                        <span>{{ auth()->user()->display_name }}</span>
                        <small>{{ auth()->user()->username }}</small>
                    </div>
                    @if(auth()->user()->isKemahasiswaan() || auth()->user()->isKajur())
                    <button type="button" class="sipma-app-profile-edit" data-toggle="modal" data-target="#editOwnNameModal" title="Edit nama" aria-label="Edit nama profil">
                        <i class="fas fa-pencil-alt" aria-hidden="true"></i>
                    </button>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="sipma-app-logout-form">
                        @csrf
                        <button type="submit" class="sipma-app-logout" aria-label="Keluar" title="Keluar">
                            <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
                        </button>
                    </form>
                </div>
            </nav>
            @endif
            @endauth

            <!-- Main Content -->
            <div id="main-content">
                {{ $slot }}
            </div>

            <footer class="bg-white border-top py-3 mt-auto">
                <div class="container my-auto">
                    <div class="text-center text-muted small">
                        SIPMA &copy; {{ date('Y') }} — Sistem Informasi Pendataan & Penanganan Pelanggaran Mahasiswa
                    </div>
                </div>
            </footer>
        </div>
        <!-- End Content Wrapper -->
    </div>
    <!-- End Wrapper -->

    <!-- ── Chart Expand Modal ── -->
    <div id="chartModal">
        <div class="chart-modal-box">
            <button class="close-modal-btn" id="closeChartModal"><i class="fas fa-times"></i></button>
            <h5 class="font-weight-bold text-dark mb-3 pr-4" id="chartModalTitle" style="color: #0f766e !important;"></h5>
            <div id="chartModalCanvasWrapper" style="position: relative; width: 100%; height: 68vh;">
                <canvas id="chartModalCanvas"></canvas>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
    <script>
        /* ── Move Bootstrap modals to <body> to avoid stacking context & backdrop trap ── */
        $(document).on('show.bs.modal', '.modal', function () {
            if (this.parentNode !== document.body) {
                $(this).appendTo('body');
            }
        });
    </script>
    <script>
        /* ── Sidebar collapse toggle ── */
        (function () {
            const btn   = document.getElementById('sidebarCollapseBtn');
            const sb    = document.getElementById('accordionSidebar');
            if (!btn || !sb) return;

            const KEY = 'sipma_sidebar_collapsed';
            // Restore state
            if (localStorage.getItem(KEY) === '1') {
                sb.classList.add('toggled');
                btn.classList.add('collapsed');
            }

            btn.addEventListener('click', function () {
                sb.classList.toggle('toggled');
                btn.classList.toggle('collapsed');
                localStorage.setItem(KEY, sb.classList.contains('toggled') ? '1' : '0');
            });

            // Mobile sidebar toggle
            const mobileBtn = document.getElementById('mobileSidebarToggle');
            if (mobileBtn) {
                mobileBtn.addEventListener('click', function () {
                    sb.classList.toggle('toggled');
                    btn.classList.toggle('collapsed');
                });
            }
        })();

        /* ── Chart expand modal ── */
        (function () {
            // Satu standar animasi untuk setiap grafik Chart.js di seluruh peran.
            // Berlaku saat grafik pertama dibuat, data diperbarui, dan modal perbesar dibuka.
            if (window.Chart && Chart.defaults) {
                Chart.defaults.animation.duration = 1700;
                Chart.defaults.animation.easing = 'easeOutBounce';
                if (Chart.defaults.transitions && Chart.defaults.transitions.active) {
                    Chart.defaults.transitions.active.animation.duration = 280;
                }
            }

            const modal      = document.getElementById('chartModal');
            const closeBtn   = document.getElementById('closeChartModal');
            const modalTitle = document.getElementById('chartModalTitle');
            let   modalChart = null;

            window.openChartModal = function (title, type, labels, datasets, options) {
                if (!modal) return;
                modalTitle.textContent = title;
                modal.classList.remove('closing');
                modal.classList.add('open');

                if (modalChart) { 
                    try { modalChart.destroy(); } catch(e){}
                    modalChart = null; 
                }

                const wrapper = document.getElementById('chartModalCanvasWrapper');
                if (wrapper) {
                    const isHorizontal = options && options.indexAxis === 'y';
                    const allVals = datasets.flatMap(d => (d.data || []).map(Number).filter(v => !isNaN(v)));
                    const maxVal = allVals.length ? Math.max(...allVals) : 0;
                    const suggestedMax = Math.max(maxVal > 0 ? Math.ceil(maxVal * 1.1) : 5, 5);

                    if (isHorizontal && labels && labels.length > 5) {
                        const barSpacing = Math.min(36, Math.max(22, 420 / labels.length));
                        wrapper.style.height = Math.min(480, Math.max(300, labels.length * barSpacing)) + 'px';
                        wrapper.style.maxHeight = 'calc(100vh - 200px)';
                        wrapper.style.overflowY = 'auto';
                    } else {
                        wrapper.style.height = 'min(440px, 58vh)';
                        wrapper.style.maxHeight = '';
                        wrapper.style.overflowY = 'hidden';
                    }

                    datasets.forEach(d => {
                        if (!d.maxBarThickness) d.maxBarThickness = 26;
                        if (!d.borderRadius) d.borderRadius = 6;
                    });

                    const mergedScales = Object.assign({}, options?.scales || {});
                    if (isHorizontal) {
                        mergedScales.x = Object.assign({
                            beginAtZero: true,
                            suggestedMax: suggestedMax,
                            ticks: { precision: 0, maxTicksLimit: 6 }
                        }, mergedScales.x || {});
                        if (mergedScales.x.suggestedMax === undefined) mergedScales.x.suggestedMax = suggestedMax;
                    } else if (type === 'bar' || type === 'line') {
                        mergedScales.y = Object.assign({
                            beginAtZero: true,
                            suggestedMax: suggestedMax,
                            ticks: { precision: 0, maxTicksLimit: 6 }
                        }, mergedScales.y || {});
                        if (mergedScales.y.suggestedMax === undefined) mergedScales.y.suggestedMax = suggestedMax;
                    }

                    wrapper.innerHTML = '<canvas id="chartModalCanvas"></canvas>';
                    
                    // Render setelah jeda singkat agar modal box selesai terbuka dan ukuran canvas presisi
                    setTimeout(() => {
                        const canvas = document.getElementById('chartModalCanvas');
                        if (!canvas) return;

                        const isHorizontal = options && options.indexAxis === 'y';
                        const isPieDoughnut = (type === 'doughnut' || type === 'pie');
                        
                        // Konfigurasi animasi spesifik saat diperbesar sesuai permintaan user:
                        // 1. Diagram batang vertikal: tumbuh dari bawah (baseline y=0)
                        // 2. Diagram batang horizontal: meluncur dari samping kiri (baseline x=0)
                        // 3. Diagram donut/pie: berputar melingkar (animateRotate)
                        let modalAnimationConfig = {
                            duration: 1500,
                            easing: 'easeOutQuart'
                        };
                        let modalAnimationsConfig = undefined;

                        if (isPieDoughnut) {
                            modalAnimationConfig.animateRotate = true;
                            modalAnimationConfig.animateScale = false;
                        } else if (isHorizontal) {
                            modalAnimationsConfig = {
                                x: {
                                    type: 'number',
                                    easing: 'easeOutQuart',
                                    duration: 1400,
                                    from: function(ctx) {
                                        if (ctx.type === 'data' && ctx.chart && ctx.chart.scales && ctx.chart.scales.x) {
                                            return ctx.chart.scales.x.getPixelForValue(0);
                                        }
                                    },
                                    delay: function(ctx) {
                                        if (ctx.type === 'data' && ctx.mode === 'default' && ctx.dataIndex !== undefined) {
                                            return ctx.dataIndex * 85;
                                        }
                                        return 0;
                                    }
                                }
                            };
                        } else {
                            // Vertical bar: dari bawah ke atas
                            modalAnimationsConfig = {
                                y: {
                                    type: 'number',
                                    easing: 'easeOutQuart',
                                    duration: 1400,
                                    from: function(ctx) {
                                        if (ctx.type === 'data' && ctx.chart && ctx.chart.scales && ctx.chart.scales.y) {
                                            return ctx.chart.scales.y.getPixelForValue(0);
                                        }
                                    },
                                    delay: function(ctx) {
                                        if (ctx.type === 'data' && ctx.mode === 'default' && ctx.dataIndex !== undefined) {
                                            return ctx.dataIndex * 85;
                                        }
                                        return 0;
                                    }
                                }
                            };
                        }

                        const modalPlugins = Object.assign({
                            legend: {
                                display: options?.plugins?.legend?.display !== false,
                                position: isPieDoughnut ? 'bottom' : (isHorizontal ? 'bottom' : 'top'),
                                labels: {
                                    font: { family: "'Plus Jakarta Sans', sans-serif", weight: '600', size: 12 },
                                    padding: 14
                                }
                            },
                            tooltip: {
                                enabled: true,
                                padding: 10,
                                cornerRadius: 8
                            }
                        }, options?.plugins || {});

                        modalChart = new Chart(canvas, {
                            type: type,
                            data: {
                                labels: labels,
                                datasets: datasets.map(ds => Object.assign({}, ds))
                            },
                            options: Object.assign({}, options || {}, {
                                responsive: true,
                                maintainAspectRatio: false,
                                resizeDelay: 300,
                                animation: modalAnimationConfig,
                                animations: modalAnimationsConfig,
                                plugins: modalPlugins,
                                scales: isPieDoughnut ? undefined : mergedScales
                            })
                        });
                    }, 50);
                }
            };

            const closeChartModal = () => {
                if (!modal || !modal.classList.contains('open')) return;
                modal.classList.add('closing');
                setTimeout(() => {
                    modal.classList.remove('open');
                    modal.classList.remove('closing');
                    if (modalChart) { 
                        try { modalChart.destroy(); } catch(e){}
                        modalChart = null; 
                    }
                }, 200);
            };

            if (closeBtn) closeBtn.addEventListener('click', closeChartModal);
            if (modal) modal.addEventListener('click', e => { if (e.target === modal) closeChartModal(); });
            document.addEventListener('keydown', e => { if (e.key === 'Escape' && modal) closeChartModal(); });
        })();
    </script>

    {{-- ── SIPMA GLOBAL ANIMATION ENGINE ── --}}
    <script>
    (function () {
        'use strict';

        /* ── 1. Count-up animation for stat numbers ── */
        function countUp(el) {
            const raw = el.textContent.replace(/[^0-9.]/g, '');
            const target = parseFloat(raw) || 0;
            if (target === 0 || isNaN(target)) return;
            const duration = 850;
            const start = performance.now();
            const isInt = Number.isInteger(target);
            function step(now) {
                const p = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - p, 3);
                const val = eased * target;
                el.textContent = isInt ? Math.round(val).toLocaleString('id-ID') : val.toFixed(1);
                if (p < 1) requestAnimationFrame(step);
                else el.textContent = isInt ? target.toLocaleString('id-ID') : target.toFixed(1);
            }
            requestAnimationFrame(step);
        }

        function initCountUps() {
            document.querySelectorAll(
                '.card .h2, .card .h3, .card [style*="font-size:2.2rem"], .card [style*="font-size: 2.2rem"]'
            ).forEach(el => {
                el.classList.add('sipma-countup');
                const card = el.closest('.card');
                if (!card) { countUp(el); return; }
                const obs = new IntersectionObserver(entries => {
                    if (entries[0].isIntersecting) { countUp(el); obs.disconnect(); }
                }, { threshold: 0.2 });
                obs.observe(card);
            });
        }

        /* ── 2. Card entrance animations — SAFE: skip cards with canvas ── */
        function initCardAnimations() {
            let delay = 0;
            document.querySelectorAll('.card').forEach(card => {
                // Skip cards that contain a chart canvas — they must stay visible
                if (card.querySelector('canvas')) return;
                // Skip cards already in the viewport (above the fold)
                const rect = card.getBoundingClientRect();
                const inView = rect.top < window.innerHeight && rect.bottom > 0;
                if (inView) {
                    // Already visible: just play a quick fade-up without hiding first
                    card.style.animation = `sipmaFadeUp 0.5s cubic-bezier(0.22,0.61,0.36,1) ${delay * 0.07}s both`;
                    delay = Math.min(delay + 1, 8);
                } else {
                    // Below fold: use IntersectionObserver to trigger when scrolled to
                    card.classList.add('sipma-animate');
                    card.setAttribute('data-anim', 'fade-up');
                    card.setAttribute('data-delay', String(Math.min((delay % 8) + 1, 8)));
                    delay++;
                    const obs = new IntersectionObserver(entries => {
                        if (entries[0].isIntersecting) {
                            card.classList.add('sipma-visible');
                            obs.disconnect();
                        }
                    }, { threshold: 0.08 });
                    obs.observe(card);
                }
            });
        }

        /* ── 3. Alert & table row animations ── */
        function initMiscAnimations() {
            document.querySelectorAll('.alert').forEach((el, i) => {
                el.style.animation = `sipmaSlideLeft 0.4s cubic-bezier(0.22,0.61,0.36,1) ${i * 0.08}s both`;
            });
        }

        /* ── 4. Smooth page transition ── */
        function pageTransition() {
            const wrapper = document.getElementById('content-wrapper')
                         || document.querySelector('#wrapper > div');
            if (!wrapper) return;
            wrapper.style.opacity = '0';
            wrapper.style.transform = 'translateY(8px)';
            wrapper.style.transition = 'opacity 0.38s ease, transform 0.38s ease';
            // Use double rAF to ensure paint happens before transition
            requestAnimationFrame(() => requestAnimationFrame(() => {
                wrapper.style.opacity = '1';
                wrapper.style.transform = 'translateY(0)';
                setTimeout(() => {
                    wrapper.style.transform = '';
                    wrapper.style.transition = '';
                    wrapper.style.opacity = '';
                }, 400);
            }));
        }

        /* ── 5. Safety fallback: ensure nothing stays opacity:0 ── */
        function safetyFallback() {
            setTimeout(() => {
                document.querySelectorAll('.sipma-animate:not(.sipma-visible)').forEach(el => {
                    el.classList.add('sipma-visible');
                });
            }, 1500);
        }

        /* ── Init ── */
        function init() {
            pageTransition();
            initCardAnimations();
            initMiscAnimations();
            initCountUps();
            safetyFallback();
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            init();
        }
    })();
    </script>
</body>
</html>

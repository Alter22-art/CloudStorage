<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — CloudStorage Akademik</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            color-scheme: dark;
            --bg-canvas: #0d1526;
            --bg-sidebar: #090f1d;
            --bg-surface: #141e33;
            --bg-raised: #1c2942;
            --bg-inset: #101a2d;
            --text-main: #e8edf7;
            --text-muted: #9aa8c2;
            --text-faint: #6f7f9d;
            --border-subtle: #25334f;
            --border-strong: #374766;
            --accent-primary: #3f6ae0;
            --accent-primary-hover: #3359c4;
            --accent-secondary: #3f6ae0;
            --accent-text: #9ab4ff;
            --accent-soft: rgba(95,135,255,.16);
            --sidebar-width: 264px;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            background-color: var(--bg-canvas);
            color: var(--text-main);
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            margin: 0;
            overflow-x: hidden;
        }

        /* Sidebar */
        .app-sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--bg-surface);
            border-right: 1px solid var(--border-subtle);
            display: flex;
            flex-direction: column;
            z-index: 1045;
            transition: transform 0.25s ease;
        }

        .brand-box {
            padding: 1.25rem 1.35rem;
            border-bottom: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .brand-logo {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            box-shadow: 0 6px 16px rgba(95, 135, 255, 0.22);
            flex-shrink: 0;
        }

        .brand-title {
            font-weight: 800;
            font-size: 1rem;
            letter-spacing: -0.02em;
            line-height: 1.15;
            color: var(--text-main);
        }

        .brand-subtitle {
            font-size: 0.72rem;
            font-weight: 500;
            color: var(--text-muted);
        }

        .sidebar-nav {
            padding: 1.1rem 0.9rem;
            flex: 1;
            overflow-y: auto;
        }

        .nav-section-label {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--text-faint);
            padding: 0 0.65rem;
            margin: 0.75rem 0 0.45rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.68rem 0.8rem;
            border-radius: 10px;
            color: #aab6ca;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.92rem;
            margin-bottom: 0.2rem;
            transition: all 0.18s ease;
        }

        .sidebar-link i {
            font-size: 1.05rem;
            color: var(--text-muted);
            transition: color 0.18s ease;
        }

        .sidebar-link:hover {
            background-color: var(--border-subtle);
            color: var(--text-main);
        }

        .sidebar-link:hover i {
            color: var(--accent-primary);
        }

        .sidebar-link.active {
            background-color: var(--accent-soft);
            color: var(--accent-primary);
            font-weight: 600;
        }

        .sidebar-link.active i {
            color: var(--accent-primary);
        }

        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid var(--border-subtle);
            background-color: var(--bg-sidebar);
        }

        .storage-pill {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            padding: 0.75rem 0.85rem;
        }

        /* Main Shell */
        .app-main-wrapper {
            margin-left: var(--sidebar-width);
            min-width: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: clip;
        }

        .app-topbar {
            background: rgba(13, 21, 38, 0.92);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border-subtle);
            padding: 0.85rem 1.75rem;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .topbar-search .form-control {
            background-color: var(--bg-inset);
            border: 1px solid var(--border-subtle);
            border-radius: 10px;
            font-size: 0.88rem;
            padding-left: 2.3rem;
        }

        .topbar-search .form-control:focus {
            background-color: var(--bg-surface);
            border-color: var(--accent-primary);
            box-shadow: 0 0 0 3px rgba(95, 135, 255, 0.12);
        }

        .topbar-search .search-icon {
            position: absolute;
            left: 0.8rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            pointer-events: none;
        }

        .app-content {
            padding: 1.75rem;
            flex: 1;
        }

        /* Cards & UI Elements */
        .saas-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }

        .hover-lift {
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .hover-lift:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px -6px rgba(15, 23, 42, 0.08);
            border-color: #c7d2fe;
        }

        .icon-badge {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .btn-primary {
            background-color: var(--accent-primary);
            border-color: var(--accent-primary);
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: var(--accent-primary-hover);
            border-color: var(--accent-primary-hover);
        }

        .btn-outline-primary {
            color: var(--accent-primary);
            border-color: #c7d2fe;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-outline-primary:hover {
            background-color: var(--accent-soft);
            border-color: var(--accent-primary);
            color: var(--accent-primary);
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            border-color: var(--border-strong);
            padding: 0.58rem 0.85rem;
            font-size: 0.9rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--accent-primary);
            box-shadow: 0 0 0 3px rgba(95, 135, 255, 0.12);
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 1040;
        }

        .sidebar-backdrop.show {
            display: block;
        }

        @media (max-width: 991.98px) {
            .app-sidebar {
                transform: translateX(-100%);
            }

            .app-sidebar.show {
                transform: translateX(0);
            }

            .app-main-wrapper {
                margin-left: 0;
            }

            .app-topbar {
                padding: 0.75rem 1rem;
            }

            .app-content {
                padding: 1.15rem;
            }
        }

        /* ===== Tema gelap: penyesuaian Bootstrap ===== */
        [data-bs-theme="dark"] {
            --bs-body-bg: var(--bg-canvas);
            --bs-body-color: var(--text-main);
            --bs-border-color: var(--border-subtle);
            --bs-secondary-bg: var(--bg-raised);
            --bs-tertiary-bg: var(--bg-inset);
            --bs-primary-rgb: 127,160,255;
            --bs-link-color-rgb: 154,180,255;
            --bs-link-hover-color-rgb: 190,207,255;
        }
        body { font-variant-numeric: tabular-nums; }
        .app-sidebar, .sidebar-footer { background: var(--bg-sidebar); }
        .sidebar-link.active { color: #fff; box-shadow: inset 3px 0 0 #7fa0ff; }
        .sidebar-link.active i, .sidebar-link:hover i { color: var(--accent-text); }
        .brand-logo { box-shadow: none; }
        .nav-section-label { text-transform: none; letter-spacing: 0; font-size: .78rem; }
        .text-secondary, .text-muted { color: var(--text-muted) !important; }
        .text-dark { color: var(--text-main) !important; }
        .bg-light, .text-bg-light {
            background-color: var(--bg-raised) !important;
            color: var(--text-main) !important;
        }
        .border { border-color: var(--border-subtle) !important; }
        .btn-light {
            --bs-btn-bg: var(--bg-raised);
            --bs-btn-color: var(--text-main);
            --bs-btn-border-color: var(--border-subtle);
            --bs-btn-hover-bg: #26375a;
            --bs-btn-hover-color: #fff;
            --bs-btn-hover-border-color: var(--border-strong);
            --bs-btn-active-bg: #26375a;
            --bs-btn-active-color: #fff;
        }
        .btn-primary { color: #fff; }
        .btn-outline-primary { color: var(--accent-text); border-color: var(--border-strong); }
        .btn-outline-primary:hover { color: #fff; }
        .form-control, .form-select {
            background-color: var(--bg-inset);
            border-color: var(--border-strong);
            color: var(--text-main);
        }
        .form-control:focus, .form-select:focus { background-color: var(--bg-inset); color: var(--text-main); }
        .form-control::placeholder, input::placeholder { color: var(--text-faint); }
        input { color: var(--text-main); }
        .modal-content, .dropdown-menu {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-strong) !important;
        }
        .stat-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            padding: 20px;
        }
        a:focus-visible, button:focus-visible { outline: 2px solid var(--accent-text); outline-offset: 2px; }
        @media (prefers-reduced-motion: reduce) { * { transition: none !important; } }

        /* ===== Tata letak baru ===== */
        .app-content { width: 100%; max-width: 1320px; margin: 0 auto; }
        @media (min-width: 992px) {
            .app-sidebar { width: 100%; height: 68px; flex-direction: row; align-items: center; border-right: 0; border-bottom: 1px solid var(--border-subtle); padding: 0 1.25rem; }
            .brand-box { border: 0; padding: 0; margin-right: 2rem; }
            .sidebar-nav { display: flex; align-items: center; gap: .35rem; padding: 0; overflow: visible; }
            .sidebar-link { margin: 0; white-space: nowrap; }
            .sidebar-link.active { box-shadow: inset 0 -3px 0 #7fa0ff; }
            .nav-section-label, .sidebar-footer { display: none; }
            .sidebar-nav > div:last-child { margin-left: auto; }
            .app-main-wrapper { margin-left: 0; padding-top: 68px; }
            .app-topbar { top: 68px; }
        }
        @media (min-width: 992px) and (max-width: 1199.98px) { .sidebar-nav > div:last-child { display: none !important; } }

        /* Dashboard: bucket di kiri, statistik jadi panel kanan */
        @media (min-width: 1100px) {
            .app-content .dash-page { display: grid; grid-template-columns: minmax(0,1fr) 270px; grid-template-rows: auto auto auto auto 1fr; column-gap: 28px; align-items: start; }
            .app-content .dash-header { grid-column: 1 / -1; grid-row: 1; }
            .app-content .dash-section-head { grid-column: 1; grid-row: 2; margin-top: 0; }
            .app-content .dash-toolbar { grid-column: 1; grid-row: 3; }
            .app-content #dashBucketContainer { grid-column: 1; grid-row: 4; }
            .app-content #dashSearchEmpty { grid-column: 1; grid-row: 5; }
            .app-content .dash-page > .row:not(#dashBucketContainer) { grid-column: 2; grid-row: 2 / span 4; }
            .app-content .dash-page > .row:not(#dashBucketContainer) > div { width: 100%; }
            .app-content #dashBucketContainer:not(.dash-list-mode) > .dash-bucket-item { width: 50%; }
        }
        .app-content .dash-header, .app-content .bucket-header { background: linear-gradient(120deg, #213a75, #16223c); border-radius: 18px; padding: 28px 30px; }
        .app-content .dash-header p, .app-content .bucket-header p { color: #c3d0ee; }

        /* My Buckets: kartu berbentuk map folder */
        .app-content #bucketContainer:not(.bucket-list-mode) { row-gap: 14px; padding-top: 14px; }
        .app-content #bucketContainer:not(.bucket-list-mode) .bucket-card { border-top-left-radius: 0; }
        .app-content #bucketContainer:not(.bucket-list-mode) .bucket-card::before { content: ""; position: absolute; left: -1px; bottom: 100%; width: 42%; height: 14px; background: var(--bg-raised); border-radius: 10px 14px 0 0; }

        /* File manager: folder di kiri, file di kanan */
        .drive-layout { display: grid; gap: 1.5rem; align-items: start; }
        .drive-layout > .saas-card { min-width: 0; margin: 0 !important; }
        @media (min-width: 1100px) { .drive-layout { grid-template-columns: 320px minmax(0,1fr); } }

        /* Pencarian: kolom tengah */
        .search-page { max-width: 860px; margin: 0 auto; }
        .search-page h3 { text-align: center; font-size: 2rem; margin: 1.5rem 0 !important; }
        .search-page .input-group .form-control { padding: 1rem 1.25rem; font-size: 1.05rem; }
        .search-page .input-group .btn { padding-inline: 1.75rem; }
    </style>

    @stack('styles')
</head>
<body>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <aside class="app-sidebar" id="appSidebar" aria-label="Navigasi Utama">
        <div class="brand-box">
            <div class="brand-logo">
                <i class="bi bi-clouds-fill"></i>
            </div>
            <div>
                <div class="brand-title">CloudStorage</div>
                <div class="brand-subtitle">Academic Bucket Hub</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-label">Menu Utama</div>

            <a href="{{ route('dashboard') }}"
               class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('buckets.index') }}"
               class="sidebar-link {{ request()->routeIs('buckets.*', 'folders.*') ? 'active' : '' }}">
                <i class="bi bi-hdd-stack"></i>
                <span>My Buckets</span>
            </a>

            <a href="{{ route('search.index') }}"
               class="sidebar-link {{ request()->routeIs('search.*') ? 'active' : '' }}">
                <i class="bi bi-search"></i>
                <span>Pencarian File</span>
            </a>

            <div class="nav-section-label">Format Didukung</div>
            <div class="px-2 d-flex flex-wrap gap-1">
                <span class="badge rounded-pill text-bg-light border text-secondary">PDF</span>
                <span class="badge rounded-pill text-bg-light border text-secondary">DOCX</span>
                <span class="badge rounded-pill text-bg-light border text-secondary">XLSX</span>
                <span class="badge rounded-pill text-bg-light border text-secondary">JPG</span>
                <span class="badge rounded-pill text-bg-light border text-secondary">JPEG</span>
            </div>
        </nav>

        <div class="sidebar-footer">
            <div class="storage-pill">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="small fw-semibold text-dark">
                        <i class="bi bi-shield-check text-indigo-600 me-1" style="color: var(--accent-primary);"></i>
                        Bucket Storage
                    </span>
                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill" style="font-size: 0.7rem;">
                        Online
                    </span>
                </div>
                <div class="text-secondary" style="font-size: 0.75rem;">
                    Simulasi Penyimpanan Awan Institusi Pendidikan
                </div>
            </div>
        </div>
    </aside>

    <div class="app-main-wrapper">
        <header class="app-topbar d-flex align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-2">
                <button type="button"
                        class="btn btn-light border d-lg-none"
                        id="sidebarToggleBtn"
                        aria-label="Buka Menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div class="d-none d-sm-block">
                    <span class="text-secondary small fw-medium">@yield('page_context', 'Academic Cloud Storage')</span>
                </div>
            </div>

            <form action="{{ route('search.index') }}" method="GET" class="topbar-search position-relative flex-grow-1" style="max-width: 420px;">
                <i class="bi bi-search search-icon"></i>
                <input type="search"
                       name="q"
                       value="{{ request('q') }}"
                       class="form-control"
                       placeholder="Cari file di seluruh bucket..."
                       aria-label="Cari file di seluruh bucket">
            </form>
        </header>

        <main class="app-content">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const sidebar = document.getElementById('appSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const toggleBtn = document.getElementById('sidebarToggleBtn');

            function openSidebar() {
                sidebar?.classList.add('show');
                backdrop?.classList.add('show');
            }

            function closeSidebar() {
                sidebar?.classList.remove('show');
                backdrop?.classList.remove('show');
            }

            toggleBtn?.addEventListener('click', function () {
                if (sidebar?.classList.contains('show')) {
                    closeSidebar();
                } else {
                    openSidebar();
                }
            });

            backdrop?.addEventListener('click', closeSidebar);
        })();
    </script>
    @stack('scripts')
</body>
</html>
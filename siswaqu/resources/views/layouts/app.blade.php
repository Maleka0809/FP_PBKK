<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — SISWAQU</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Newsreader:opsz,wght@6..72,500;6..72,600;6..72,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sq-forest: #2F5F43;
            --sq-forest-hover: #244A34;
            --sq-forest-deep: #193324;
            --sq-forest-tint: #EAF1EC;
            --sq-forest-border: #C3D6CA;

            --sq-gold: #F2D34F;
            --sq-gold-hover: #E5C435;
            --sq-gold-tint: #FCF5D4;
            --sq-gold-ink: #18281E;

            --sq-cream: #FBFBF6;
            --sq-paper: #FFFFFF;
            --sq-surface: #F3F3EB;
            --sq-border: #DFE1D4;
            --sq-border-strong: #C9CCB9;

            --sq-ink: #1A241E;
            --sq-ink-muted: #536057;
            --sq-crimson: #9B2C2C;
            --sq-crimson-hover: #7D2121;
            --sq-crimson-tint: #FBEAEA;

            --sidebar-width: 264px;

            /* Bootstrap token overrides */
            --bs-primary: #2F5F43;
            --bs-primary-rgb: 47, 95, 67;
            --bs-secondary: #536057;
            --bs-body-bg: #FBFBF6;
            --bs-body-color: #1A241E;
            --bs-border-color: #DFE1D4;
            --bs-link-color: #2F5F43;
            --bs-link-hover-color: #193324;
            --bs-font-sans-serif: 'Plus Jakarta Sans', system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        body {
            background-color: var(--sq-cream);
            color: var(--sq-ink);
            min-height: 100vh;
            font-family: var(--bs-font-sans-serif);
            -webkit-font-smoothing: antialiased;
        }

        .font-editorial {
            font-family: 'Newsreader', Georgia, serif;
        }

        code {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 0.84em;
            color: var(--sq-forest-deep);
            background-color: var(--sq-surface);
            border: 1px solid var(--sq-border);
            padding: 0.12rem 0.42rem;
            border-radius: 0.3rem;
        }

        /* Sidebar */
        .sidebar-desktop {
            width: var(--sidebar-width);
            background-color: var(--sq-forest);
            border-right: 1px solid var(--sq-forest-deep);
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1030;
        }
        .offcanvas-sidebar {
            background-color: var(--sq-forest);
            width: var(--sidebar-width) !important;
        }
        .sidebar-link {
            color: rgba(251, 251, 246, 0.84);
            border-radius: 0.45rem;
            padding: 0.56rem 0.85rem;
            font-size: 0.9rem;
            font-weight: 500;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .sidebar-link:hover {
            color: #FFFFFF;
            background-color: rgba(251, 251, 246, 0.1);
        }
        .sidebar-link.active {
            color: var(--sq-gold-ink) !important;
            background-color: var(--sq-gold) !important;
            font-weight: 700;
        }
        .sidebar-link.active i {
            color: var(--sq-gold-ink);
        }

        /* Layout */
        .main-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: var(--sq-cream);
        }
        @media (min-width: 992px) {
            .main-wrapper {
                margin-left: var(--sidebar-width);
            }
        }
        .top-navbar {
            background-color: var(--sq-cream);
            border-bottom: 1px solid var(--sq-border);
        }

        /* Cards & Tables */
        .card {
            background-color: var(--sq-paper);
            border: 1px solid var(--sq-border);
            border-radius: 0.65rem;
            box-shadow: 0 1px 2px rgba(26, 36, 30, 0.04);
        }
        .card-header {
            background-color: var(--sq-paper) !important;
            border-bottom: 1px solid var(--sq-border);
        }
        .card-footer {
            background-color: var(--sq-paper) !important;
            border-top: 1px solid var(--sq-border);
        }
        .table {
            --bs-table-bg: transparent;
            --bs-table-hover-bg: #F6F7F0;
            --bs-table-border-color: var(--sq-border);
            color: var(--sq-ink);
        }
        .table > thead.table-light th,
        .table > thead th {
            background-color: var(--sq-surface) !important;
            color: var(--sq-ink-muted);
            font-size: 0.76rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid var(--sq-border-strong);
        }
        .table > :not(caption) > * > * {
            padding: 0.78rem 0.9rem;
            vertical-align: middle;
        }

        /* Typography & Utility Harmony */
        .text-primary { color: var(--sq-forest) !important; }
        .text-success { color: #245B3D !important; }
        .text-warning { color: #8A6A00 !important; }
        .text-info { color: var(--sq-forest) !important; }
        .text-muted { color: var(--sq-ink-muted) !important; }
        .bg-light { background-color: var(--sq-surface) !important; }
        .bg-white { background-color: var(--sq-paper) !important; }
        .border-success { border-color: var(--sq-forest) !important; }
        .card-header.bg-success {
            background-color: var(--sq-forest) !important;
            border-bottom-color: var(--sq-forest-deep) !important;
        }
        .card-header.bg-success .text-success {
            color: var(--sq-forest-deep) !important;
        }

        /* Badges with guaranteed contrast */
        .badge.bg-primary {
            background-color: var(--sq-forest) !important;
            color: var(--sq-cream) !important;
        }
        .badge.bg-success {
            background-color: #255D3F !important;
            color: #FFFFFF !important;
        }
        .badge.bg-warning {
            background-color: var(--sq-gold) !important;
            color: var(--sq-gold-ink) !important;
        }
        .badge.bg-info {
            background-color: var(--sq-gold) !important;
            color: var(--sq-gold-ink) !important;
        }
        .badge.bg-secondary {
            background-color: var(--sq-surface) !important;
            color: var(--sq-ink) !important;
            border: 1px solid var(--sq-border-strong);
        }
        .badge.bg-danger {
            background-color: var(--sq-crimson) !important;
            color: #FFFFFF !important;
        }
        .bg-primary-subtle {
            background-color: var(--sq-forest-tint) !important;
            color: var(--sq-forest-deep) !important;
        }
        .bg-success-subtle {
            background-color: var(--sq-forest-tint) !important;
            color: var(--sq-forest-deep) !important;
        }
        .border-primary-subtle { border-color: var(--sq-forest-border) !important; }
        .border-success-subtle { border-color: var(--sq-forest-border) !important; }

        /* Buttons */
        .btn {
            border-radius: 0.45rem;
            font-weight: 600;
        }
        .btn-primary {
            --bs-btn-bg: var(--sq-forest);
            --bs-btn-border-color: var(--sq-forest);
            --bs-btn-color: #FBFBF6;
            --bs-btn-hover-bg: var(--sq-forest-hover);
            --bs-btn-hover-border-color: var(--sq-forest-hover);
            --bs-btn-hover-color: #FFFFFF;
            --bs-btn-active-bg: var(--sq-forest-deep);
            --bs-btn-active-border-color: var(--sq-forest-deep);
            --bs-btn-active-color: #FFFFFF;
            --bs-btn-disabled-bg: #6F8D7B;
            --bs-btn-disabled-border-color: #6F8D7B;
        }
        .btn-outline-primary {
            --bs-btn-color: var(--sq-forest);
            --bs-btn-border-color: var(--sq-forest);
            --bs-btn-hover-bg: var(--sq-forest);
            --bs-btn-hover-border-color: var(--sq-forest);
            --bs-btn-hover-color: #FBFBF6;
            --bs-btn-active-bg: var(--sq-forest-deep);
            --bs-btn-active-border-color: var(--sq-forest-deep);
        }
        .btn-gold {
            background-color: var(--sq-gold);
            border: 1px solid #DFBE34;
            color: var(--sq-gold-ink);
        }
        .btn-gold:hover {
            background-color: var(--sq-gold-hover);
            border-color: #C9A925;
            color: var(--sq-gold-ink);
        }
        .btn-secondary {
            --bs-btn-bg: var(--sq-surface);
            --bs-btn-border-color: var(--sq-border-strong);
            --bs-btn-color: var(--sq-ink);
            --bs-btn-hover-bg: #E6E8DC;
            --bs-btn-hover-border-color: #B4B8A3;
            --bs-btn-hover-color: var(--sq-ink);
        }
        .btn-outline-secondary {
            --bs-btn-color: var(--sq-ink-muted);
            --bs-btn-border-color: var(--sq-border-strong);
            --bs-btn-hover-bg: var(--sq-surface);
            --bs-btn-hover-border-color: var(--sq-ink-muted);
            --bs-btn-hover-color: var(--sq-ink);
        }
        .btn-danger {
            --bs-btn-bg: var(--sq-crimson);
            --bs-btn-border-color: var(--sq-crimson);
            --bs-btn-color: #FFFFFF;
            --bs-btn-hover-bg: var(--sq-crimson-hover);
            --bs-btn-hover-border-color: var(--sq-crimson-hover);
        }
        .btn-outline-danger {
            --bs-btn-color: var(--sq-crimson);
            --bs-btn-border-color: #D8A7A7;
            --bs-btn-hover-bg: var(--sq-crimson);
            --bs-btn-hover-border-color: var(--sq-crimson);
            --bs-btn-hover-color: #FFFFFF;
        }
        .btn-outline-success {
            --bs-btn-color: var(--sq-forest);
            --bs-btn-border-color: var(--sq-forest-border);
            --bs-btn-hover-bg: var(--sq-forest);
            --bs-btn-hover-border-color: var(--sq-forest);
            --bs-btn-hover-color: #FBFBF6;
        }

        /* Forms */
        .form-control, .form-select, .input-group-text {
            border-color: var(--sq-border-strong);
            color: var(--sq-ink);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--sq-forest);
            box-shadow: 0 0 0 0.2rem rgba(47, 95, 67, 0.16);
        }
        .input-group-text {
            background-color: var(--sq-surface) !important;
            color: var(--sq-ink-muted);
        }

        /* Pagination */
        .pagination {
            --bs-pagination-color: var(--sq-forest);
            --bs-pagination-hover-color: var(--sq-forest-deep);
            --bs-pagination-hover-bg: var(--sq-forest-tint);
            --bs-pagination-active-bg: var(--sq-forest);
            --bs-pagination-active-border-color: var(--sq-forest);
            --bs-pagination-active-color: #FBFBF6;
            --bs-pagination-border-color: var(--sq-border);
        }

        /* Alerts */
        .alert-success {
            background-color: var(--sq-forest-tint);
            border-color: var(--sq-forest-border);
            color: var(--sq-forest-deep);
        }
        .alert-warning {
            background-color: var(--sq-gold-tint);
            border-color: #E7CF6A;
            color: var(--sq-gold-ink);
        }
        .alert-danger {
            background-color: var(--sq-crimson-tint);
            border-color: #E4B7B7;
            color: #6E1C1C;
        }

        /* Editorial KPI card */
        .kpi-card {
            border-top: 3px solid var(--sq-forest);
        }
        .kpi-card.kpi-gold {
            border-top-color: var(--sq-gold);
        }
        .kpi-value {
            font-family: 'Newsreader', Georgia, serif;
            font-size: 2rem;
            font-weight: 700;
            line-height: 1.05;
            color: var(--sq-ink);
            font-variant-numeric: tabular-nums;
        }
        .kpi-label {
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--sq-ink-muted);
        }
        .kpi-icon {
            color: var(--sq-forest);
            opacity: 0.85;
            font-size: 1.2rem;
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Desktop Sidebar -->
    <aside class="sidebar-desktop d-none d-lg-block">
        @include('layouts.partials.sidebar-menu')
    </aside>

    <!-- Mobile Offcanvas Sidebar -->
    <div class="offcanvas offcanvas-start offcanvas-sidebar text-white d-lg-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
        <div class="position-absolute top-0 end-0 p-2">
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        @include('layouts.partials.sidebar-menu')
    </div>

    <div class="main-wrapper">
        <!-- Top Navbar -->
        <header class="top-navbar sticky-top px-3 px-lg-4 py-2">
            <div class="d-flex align-items-center justify-content-between" style="min-height: 48px;">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div>
                        <h1 class="h4 mb-0 fw-bold font-editorial" style="color: var(--sq-ink);">@yield('page_title', 'Dashboard')</h1>
                        @hasSection('page_subtitle')
                            <div class="small text-muted d-none d-sm-block">@yield('page_subtitle')</div>
                        @endif
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <span class="small d-none d-md-inline-flex align-items-center px-2 py-1 rounded-2" style="background-color: var(--sq-surface); color: var(--sq-ink-muted); border: 1px solid var(--sq-border);">
                        <i class="bi bi-calendar3 me-1 text-primary"></i> {{ now()->format('d M Y') }}
                    </span>
                    <div class="dropdown">
                        <button class="btn btn-sm dropdown-toggle d-flex align-items-center gap-2" style="background-color: var(--sq-paper); border: 1px solid var(--sq-border-strong); color: var(--sq-ink);" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle text-primary"></i>
                            <span class="d-none d-sm-inline fw-medium">{{ auth()->user()->name }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li>
                                <span class="dropdown-item-text small text-muted">
                                    {{ auth()->user()->email }}<br>
                                    <span class="badge bg-secondary text-uppercase mt-1">{{ auth()->user()->role }}</span>
                                </span>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <main class="container-fluid px-3 px-lg-4 py-4 flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-octagon-fill me-1"></i> Terdapat kesalahan pada input:</div>
                    <ul class="mb-0 ps-3 small">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="px-3 px-lg-4 py-3 border-top text-center text-sm-start" style="background-color: var(--sq-cream); border-color: var(--sq-border) !important;">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center small text-muted">
                <span>&copy; {{ date('Y') }} <strong style="color: var(--sq-forest);">SISWAQU</strong> — Sistem Informasi Akademik Sekolah</span>
                <span>Administrasi Data &amp; Penilaian Akademik</span>
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('form[data-confirm]').forEach(function (form) {
                form.addEventListener('submit', function (e) {
                    const message = form.getAttribute('data-confirm') || 'Apakah Anda yakin ingin menghapus data ini?';
                    if (!window.confirm(message)) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
    @stack('scripts')
</body>
</html>

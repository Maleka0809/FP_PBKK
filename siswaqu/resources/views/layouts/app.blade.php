<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — SISWAQU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #1e293b;
        }
        body {
            background-color: #f1f5f9;
            min-height: 100vh;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        .sidebar-desktop {
            width: var(--sidebar-width);
            background-color: var(--sidebar-bg);
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1030;
        }
        .offcanvas-sidebar {
            background-color: var(--sidebar-bg);
            width: var(--sidebar-width) !important;
        }
        .sidebar-link {
            color: rgba(255, 255, 255, 0.78);
            border-radius: 0.5rem;
            padding: 0.55rem 0.85rem;
            font-size: 0.92rem;
            transition: all 0.15s ease;
        }
        .sidebar-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.09);
        }
        .sidebar-link.active {
            color: #ffffff;
            background-color: #2563eb !important;
            font-weight: 600;
        }
        .main-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        @media (min-width: 992px) {
            .main-wrapper {
                margin-left: var(--sidebar-width);
            }
        }
        .top-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .card {
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 0.75rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
        }
        .table > :not(caption) > * > * {
            padding: 0.75rem 0.85rem;
            vertical-align: middle;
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
                        <h1 class="h5 mb-0 fw-bold text-dark">@yield('page_title', 'Dashboard')</h1>
                        @hasSection('page_subtitle')
                            <div class="small text-muted d-none d-sm-block">@yield('page_subtitle')</div>
                        @endif
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <span class="small text-muted d-none d-md-inline">
                        <i class="bi bi-calendar3 me-1"></i> {{ now()->format('d M Y') }}
                    </span>
                    <div class="dropdown">
                        <button class="btn btn-light border btn-sm dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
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

        <footer class="px-3 px-lg-4 py-3 bg-white border-top text-center text-sm-start">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center small text-muted">
                <span>&copy; {{ date('Y') }} <strong>SISWAQU</strong> — Sistem Informasi Akademik Sekolah</span>
                <span>Laravel {{ app()->version() }} &bull; Bootstrap 5</span>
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

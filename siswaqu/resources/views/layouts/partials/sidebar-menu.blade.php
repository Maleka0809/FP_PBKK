@php
    $user = auth()->user();
    $roleBadge = match($user->role) {
        'admin' => 'bg-primary',
        'guru' => 'bg-success',
        default => 'bg-info text-dark',
    };
@endphp

<div class="d-flex flex-column h-100">
    <div class="px-3 py-3 border-bottom border-secondary border-opacity-25 d-flex align-items-center gap-2">
        <div class="rounded-3 bg-primary d-flex align-items-center justify-content-center text-white fw-bold shadow-sm" style="width: 40px; height: 40px;">
            <i class="bi bi-mortarboard-fill fs-5"></i>
        </div>
        <div>
            <div class="fw-bold text-white lh-1 fs-5">SISWAQU</div>
            <small class="text-white-50" style="font-size: 0.75rem;">Sistem Informasi Akademik</small>
        </div>
    </div>

    <div class="px-3 py-3 border-bottom border-secondary border-opacity-25">
        <div class="small text-white-50">Login sebagai</div>
        <div class="fw-semibold text-white text-truncate">{{ $user->name }}</div>
        <span class="badge {{ $roleBadge }} text-uppercase mt-1" style="font-size: 0.7rem;">{{ $user->role }}</span>
    </div>

    <div class="px-2 py-3 flex-grow-1 overflow-y-auto">
        <div class="px-2 mb-1 text-uppercase text-white-50 fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.05em;">Menu Utama</div>
        <ul class="nav nav-pills flex-column gap-1 mb-3">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
        </ul>

        @if($user->isAdmin())
            <div class="px-2 mb-1 text-uppercase text-white-50 fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.05em;">Data Master</div>
            <ul class="nav nav-pills flex-column gap-1 mb-3">
                <li class="nav-item">
                    <a href="{{ route('kelas.index') }}" class="nav-link sidebar-link {{ request()->routeIs('kelas.*') ? 'active' : '' }}">
                        <i class="bi bi-building me-2"></i> Data Kelas
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('guru.index') }}" class="nav-link sidebar-link {{ request()->routeIs('guru.*') ? 'active' : '' }}">
                        <i class="bi bi-person-workspace me-2"></i> Data Guru
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('mapel.index') }}" class="nav-link sidebar-link {{ request()->routeIs('mapel.*') ? 'active' : '' }}">
                        <i class="bi bi-journal-bookmark-fill me-2"></i> Mata Pelajaran
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('siswa.index') }}" class="nav-link sidebar-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}">
                        <i class="bi bi-people-fill me-2"></i> Data Siswa
                    </a>
                </li>
            </ul>

            <div class="px-2 mb-1 text-uppercase text-white-50 fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.05em;">Akademik & Sistem</div>
            <ul class="nav nav-pills flex-column gap-1">
                <li class="nav-item">
                    <a href="{{ route('nilai.index') }}" class="nav-link sidebar-link {{ request()->routeIs('nilai.*') ? 'active' : '' }}">
                        <i class="bi bi-award-fill me-2"></i> Data Nilai
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('laporan.index') }}" class="nav-link sidebar-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-pdf-fill me-2"></i> Laporan PDF
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('users.index') }}" class="nav-link sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="bi bi-person-gear me-2"></i> Data Pengguna
                    </a>
                </li>
            </ul>
        @elseif($user->isGuru())
            <div class="px-2 mb-1 text-uppercase text-white-50 fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.05em;">Portal Guru</div>
            <ul class="nav nav-pills flex-column gap-1">
                <li class="nav-item">
                    <a href="{{ route('guru.index') }}" class="nav-link sidebar-link {{ request()->routeIs('guru.*') ? 'active' : '' }}">
                        <i class="bi bi-person-badge me-2"></i> Data Diri Guru
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('kelas.index') }}" class="nav-link sidebar-link {{ request()->routeIs('kelas.*') ? 'active' : '' }}">
                        <i class="bi bi-building me-2"></i> Daftar Kelas
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('siswa.index') }}" class="nav-link sidebar-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}">
                        <i class="bi bi-people me-2"></i> Daftar Siswa
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('mapel.index') }}" class="nav-link sidebar-link {{ request()->routeIs('mapel.*') ? 'active' : '' }}">
                        <i class="bi bi-journal-bookmark me-2"></i> Mapel Diampu
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('nilai.index') }}" class="nav-link sidebar-link {{ request()->routeIs('nilai.*') ? 'active' : '' }}">
                        <i class="bi bi-pencil-square me-2"></i> Kelola Nilai
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('laporan.index') }}" class="nav-link sidebar-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-pdf me-2"></i> Laporan Mapel
                    </a>
                </li>
            </ul>
        @else
            <div class="px-2 mb-1 text-uppercase text-white-50 fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.05em;">Portal Siswa</div>
            <ul class="nav nav-pills flex-column gap-1">
                <li class="nav-item">
                    <a href="{{ route('siswa.index') }}" class="nav-link sidebar-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}">
                        <i class="bi bi-person-vcard me-2"></i> Data Diri Siswa
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('nilai.index') }}" class="nav-link sidebar-link {{ request()->routeIs('nilai.*') ? 'active' : '' }}">
                        <i class="bi bi-card-checklist me-2"></i> Daftar Nilai Saya
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('laporan.index') }}" class="nav-link sidebar-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-pdf me-2"></i> Cetak Rekap Nilai
                    </a>
                </li>
            </ul>
        @endif
    </div>

    <div class="p-3 border-top border-secondary border-opacity-25">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm w-100 d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>
</div>

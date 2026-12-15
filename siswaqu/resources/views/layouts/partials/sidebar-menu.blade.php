@php
    $user = auth()->user();
    $roleBadgeStyle = match($user->role) {
        'admin' => 'background-color: #F2D34F; color: #18281E;',
        'guru' => 'background-color: #FBFBF6; color: #193324;',
        default => 'background-color: rgba(251, 251, 246, 0.16); color: #FBFBF6; border: 1px solid rgba(251, 251, 246, 0.35);',
    };
@endphp

<div class="d-flex flex-column h-100">
    <div class="px-3 py-3 d-flex align-items-center gap-2" style="border-bottom: 1px solid rgba(251, 251, 246, 0.14);">
        <div class="rounded-2 d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px; background-color: #F2D34F; color: #18281E;">
            <i class="bi bi-mortarboard-fill fs-5"></i>
        </div>
        <div>
            <div class="font-editorial fw-bold lh-1 fs-4" style="color: #FBFBF6; letter-spacing: 0.01em;">SISWAQU</div>
            <small style="font-size: 0.72rem; color: rgba(251, 251, 246, 0.72);">Portal Akademik Sekolah</small>
        </div>
    </div>

    <div class="px-3 py-3" style="border-bottom: 1px solid rgba(251, 251, 246, 0.14); background-color: rgba(24, 49, 35, 0.35);">
        <div class="small" style="color: rgba(251, 251, 246, 0.68); font-size: 0.72rem;">Masuk sebagai</div>
        <div class="fw-semibold text-truncate mt-1" style="color: #FBFBF6;">{{ $user->name }}</div>
        <span class="badge text-uppercase mt-2" style="font-size: 0.68rem; letter-spacing: 0.05em; {{ $roleBadgeStyle }}">{{ $user->role }}</span>
    </div>

    <div class="px-2 py-3 flex-grow-1 overflow-y-auto">
        <div class="px-2 mb-1 text-uppercase fw-semibold" style="font-size: 0.68rem; letter-spacing: 0.08em; color: rgba(251, 251, 246, 0.58);">Menu Utama</div>
        <ul class="nav nav-pills flex-column gap-1 mb-3">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
        </ul>

        @if($user->isAdmin())
            <div class="px-2 mb-1 text-uppercase fw-semibold" style="font-size: 0.68rem; letter-spacing: 0.08em; color: rgba(251, 251, 246, 0.58);">Data Master</div>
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

            <div class="px-2 mb-1 text-uppercase fw-semibold" style="font-size: 0.68rem; letter-spacing: 0.08em; color: rgba(251, 251, 246, 0.58);">Akademik &amp; Sistem</div>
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
            <div class="px-2 mb-1 text-uppercase fw-semibold" style="font-size: 0.68rem; letter-spacing: 0.08em; color: rgba(251, 251, 246, 0.58);">Portal Guru</div>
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
            <div class="px-2 mb-1 text-uppercase fw-semibold" style="font-size: 0.68rem; letter-spacing: 0.08em; color: rgba(251, 251, 246, 0.58);">Portal Siswa</div>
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

    <div class="p-3" style="border-top: 1px solid rgba(251, 251, 246, 0.14);">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm w-100 d-flex align-items-center justify-content-center gap-2" style="background-color: rgba(251, 251, 246, 0.1); color: #FBFBF6; border: 1px solid rgba(251, 251, 246, 0.28);">
                <i class="bi bi-box-arrow-right"></i> Keluar
            </button>
        </form>
    </div>
</div>

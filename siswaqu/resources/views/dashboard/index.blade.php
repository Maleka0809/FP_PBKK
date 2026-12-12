@extends('layouts.app')

@section('title', 'Dashboard Akademik')
@section('page_title', 'Dashboard Akademik')
@section('page_subtitle', 'Ringkasan data akademik sekolah sesuai hak akses Anda')

@section('content')
<!-- Kartu Ringkasan Utama (FR-028) -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-medium">Total Siswa</div>
                    <div class="h3 fw-bold mb-0 mt-1">{{ $stats['siswa'] }}</div>
                </div>
                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-medium">Total Guru</div>
                    <div class="h3 fw-bold mb-0 mt-1">{{ $stats['guru'] }}</div>
                </div>
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="bi bi-person-workspace"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-medium">Total Kelas</div>
                    <div class="h3 fw-bold mb-0 mt-1">{{ $stats['kelas'] }}</div>
                </div>
                <div class="stat-icon bg-warning-subtle text-warning-emphasis">
                    <i class="bi bi-building"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-medium">Mata Pelajaran</div>
                    <div class="h3 fw-bold mb-0 mt-1">{{ $stats['mapel'] }}</div>
                </div>
                <div class="stat-icon bg-info-subtle text-info-emphasis">
                    <i class="bi bi-journal-bookmark-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Ringkasan Sesuai Role (FR-029) -->
@if(auth()->user()->isAdmin())
    <div class="card mb-4">
        <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <div class="fw-bold">Aksi Cepat Administrator</div>
                <div class="small text-muted">Total {{ $stats['users'] }} akun pengguna terdaftar dan {{ $stats['nilai'] }} data nilai tersimpan.</div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('siswa.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-person-plus me-1"></i>Tambah Siswa</a>
                <a href="{{ route('guru.create') }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Guru</a>
                <a href="{{ route('mapel.create') }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Mapel</a>
                <a href="{{ route('nilai.create') }}" class="btn btn-sm btn-outline-success"><i class="bi bi-pencil-square me-1"></i>Input Nilai</a>
                <a href="{{ route('laporan.index') }}" class="btn btn-sm btn-danger"><i class="bi bi-file-earmark-pdf me-1"></i>Laporan PDF</a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 mb-0 fw-bold">Sebaran Siswa per Kelas</h2>
                    <a href="{{ route('kelas.index') }}" class="small text-decoration-none">Kelola Kelas</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kelas</th>
                                <th>Tahun Ajaran</th>
                                <th class="text-center">Siswa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ringkasanKelas as $k)
                                <tr>
                                    <td class="fw-semibold">
                                        <a href="{{ route('kelas.show', $k) }}" class="text-decoration-none">{{ $k->nama_kelas }}</a>
                                    </td>
                                    <td class="small text-muted">{{ $k->tahun_ajaran }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-primary rounded-pill">{{ $k->siswa_count }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-3 text-muted">Belum ada data kelas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 mb-0 fw-bold">Pembaruan Nilai Terbaru</h2>
                    <a href="{{ route('nilai.index') }}" class="small text-decoration-none">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Siswa</th>
                                <th>Kelas</th>
                                <th>Mata Pelajaran</th>
                                <th class="text-center">Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($nilaiTerbaru as $n)
                                <tr>
                                    <td class="fw-medium">{{ $n->siswa?->nama }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $n->siswa?->kelas?->nama_kelas }}</span></td>
                                    <td>{{ $n->mapel?->nama_mapel }}</td>
                                    <td class="text-center">
                                        <span class="fw-bold me-1">{{ $n->nilai_formatted }}</span>
                                        <span class="badge {{ $n->predikat_badge_class }}">{{ $n->predikat }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-3 text-muted">Belum ada data nilai.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@elseif(auth()->user()->isGuru())
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 mb-0 fw-bold"><i class="bi bi-journal-check me-2 text-success"></i>Mata Pelajaran yang Saya Ampu</h2>
                    <span class="badge bg-success">{{ $mapelDiampu->count() }} Mapel ({{ $totalNilaiGuru }} Nilai)</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Mata Pelajaran</th>
                                <th class="text-center">Nilai</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($mapelDiampu as $m)
                                <tr>
                                    <td><code>{{ $m->kode_mapel }}</code></td>
                                    <td class="fw-semibold">{{ $m->nama_mapel }}</td>
                                    <td class="text-center"><span class="badge bg-primary rounded-pill">{{ $m->nilai_count }}</span></td>
                                    <td class="text-end">
                                        <a href="{{ route('nilai.create', ['mapel_id' => $m->id]) }}" class="btn btn-sm btn-primary">Input Nilai</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Anda belum ditugaskan pada mata pelajaran tertentu.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 mb-0 fw-bold">Nilai Terbaru pada Mapel Saya</h2>
                    <a href="{{ route('nilai.index') }}" class="small text-decoration-none">Kelola Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Siswa</th>
                                <th>Kelas</th>
                                <th>Mapel</th>
                                <th class="text-center">Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($nilaiTerbaruGuru as $n)
                                <tr>
                                    <td class="fw-medium">{{ $n->siswa?->nama }}</td>
                                    <td>{{ $n->siswa?->kelas?->nama_kelas }}</td>
                                    <td>{{ $n->mapel?->nama_mapel }}</td>
                                    <td class="text-center fw-bold">{{ $n->nilai_formatted }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada nilai yang diinput.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@else
    <!-- Portal Dashboard Siswa -->
    @if(!$siswa)
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>
            Akun Anda belum terhubung dengan data Siswa. Silakan hubungi Administrator.
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header bg-white py-3">
                        <h2 class="h6 mb-0 fw-bold">Profil Singkat Siswa</h2>
                    </div>
                    <div class="card-body">
                        <div class="mb-2"><span class="text-muted small d-block">Nama Lengkap</span><strong>{{ $siswa->nama }}</strong></div>
                        <div class="mb-2"><span class="text-muted small d-block">NIS</span><code>{{ $siswa->nis }}</code></div>
                        <div class="mb-3"><span class="text-muted small d-block">Kelas</span><span class="badge bg-primary">{{ $siswa->kelas?->nama_kelas }} ({{ $siswa->kelas?->tahun_ajaran }})</span></div>
                        <div class="d-grid gap-2">
                            <a href="{{ route('siswa.index') }}" class="btn btn-outline-primary btn-sm">Lihat Biodata Lengkap</a>
                            <a href="{{ route('laporan.nilai-siswa') }}" class="btn btn-danger btn-sm">
                                <i class="bi bi-file-earmark-pdf me-1"></i> Unduh PDF Nilai Saya
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card h-100">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h2 class="h6 mb-0 fw-bold">Daftar Nilai Saya</h2>
                        <span class="badge bg-primary">{{ $nilaiSiswa->count() }} Mata Pelajaran</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Guru Pengampu</th>
                                    <th class="text-center">Nilai</th>
                                    <th class="text-center">Predikat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($nilaiSiswa as $n)
                                    <tr>
                                        <td><code>{{ $n->mapel?->kode_mapel }}</code></td>
                                        <td class="fw-semibold">{{ $n->mapel?->nama_mapel }}</td>
                                        <td class="small text-muted">{{ $n->mapel?->guru?->nama }}</td>
                                        <td class="text-center fw-bold">{{ $n->nilai_formatted }}</td>
                                        <td class="text-center">
                                            <span class="badge {{ $n->predikat_badge_class }}">{{ $n->predikat }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Belum ada nilai yang diinput oleh guru.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endif
@endsection

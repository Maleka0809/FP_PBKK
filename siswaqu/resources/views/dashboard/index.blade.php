@extends('layouts.app')

@section('title', 'Dashboard Akademik')
@section('page_title', 'Dashboard Akademik')
@section('page_subtitle', 'Ringkasan data akademik sekolah sesuai hak akses Anda')

@section('content')
<!-- Ringkasan Statistik Sekolah -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex flex-column justify-content-between">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="kpi-label">Total Siswa</span>
                    <i class="bi bi-people kpi-icon"></i>
                </div>
                <div class="kpi-value">{{ $stats['siswa'] }}</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card kpi-card kpi-gold h-100">
            <div class="card-body d-flex flex-column justify-content-between">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="kpi-label">Total Guru</span>
                    <i class="bi bi-person-workspace kpi-icon"></i>
                </div>
                <div class="kpi-value">{{ $stats['guru'] }}</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex flex-column justify-content-between">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="kpi-label">Total Kelas</span>
                    <i class="bi bi-building kpi-icon"></i>
                </div>
                <div class="kpi-value">{{ $stats['kelas'] }}</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card kpi-card kpi-gold h-100">
            <div class="card-body d-flex flex-column justify-content-between">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="kpi-label">Mata Pelajaran</span>
                    <i class="bi bi-journal-bookmark kpi-icon"></i>
                </div>
                <div class="kpi-value">{{ $stats['mapel'] }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Ringkasan Sesuai Role -->
@if(auth()->user()->isAdmin())
    <div class="card mb-4" style="background-color: var(--sq-surface); border-color: var(--sq-border-strong);">
        <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="fw-bold" style="color: var(--sq-ink);">Pintasan Administrator</div>
                <div class="small text-muted">Total {{ $stats['users'] }} akun pengguna terdaftar dan {{ $stats['nilai'] }} catatan nilai tersimpan.</div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('siswa.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-person-plus me-1"></i>Tambah Siswa</a>
                <a href="{{ route('guru.create') }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Guru</a>
                <a href="{{ route('mapel.create') }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Mapel</a>
                <a href="{{ route('nilai.create') }}" class="btn btn-sm btn-gold"><i class="bi bi-pencil-square me-1"></i>Input Nilai</a>
                <a href="{{ route('laporan.index') }}" class="btn btn-sm btn-outline-danger"><i class="bi bi-file-earmark-pdf me-1"></i>Laporan PDF</a>
            </div>
        </div>
    </div>

    <!-- Grafik Analitik Admin -->
    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 mb-0 fw-bold">Grafik Jumlah Siswa per Kelas</h2>
                    <span class="small text-muted">Total {{ $stats['siswa'] }} siswa</span>
                </div>
                <div class="card-body">
                    @if($ringkasanKelas->isEmpty())
                        <div class="text-center py-5 text-muted small">Belum ada data kelas untuk ditampilkan.</div>
                    @else
                        <div style="height: 250px;">
                            <canvas id="adminKelasChart"></canvas>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 mb-0 fw-bold">Sebaran Predikat Nilai</h2>
                    <span class="small text-muted">{{ array_sum($chartPredikat['data']) }} nilai</span>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    @if(array_sum($chartPredikat['data']) === 0)
                        <div class="text-center py-5 text-muted small">Belum ada data nilai untuk ditampilkan.</div>
                    @else
                        <div style="height: 250px; width: 100%;">
                            <canvas id="adminPredikatChart"></canvas>
                        </div>
                    @endif
                </div>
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
    <!-- Grafik Analitik Guru -->
    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 mb-0 fw-bold">Rata-rata Nilai per Mapel Diampu</h2>
                    <span class="small text-muted">{{ $mapelDiampu->count() }} mapel</span>
                </div>
                <div class="card-body">
                    @if($mapelDiampu->isEmpty() || $totalNilaiGuru === 0)
                        <div class="text-center py-5 text-muted small">Belum ada data nilai pada mata pelajaran yang Anda ampu.</div>
                    @else
                        <div style="height: 250px;">
                            <canvas id="guruMapelChart"></canvas>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 mb-0 fw-bold">Sebaran Predikat Nilai Mapel Saya</h2>
                    <span class="small text-muted">{{ $totalNilaiGuru }} nilai</span>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    @if($totalNilaiGuru === 0)
                        <div class="text-center py-5 text-muted small">Belum ada nilai yang diinput.</div>
                    @else
                        <div style="height: 250px; width: 100%;">
                            <canvas id="guruPredikatChart"></canvas>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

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

@if(auth()->user()->isAdmin() || auth()->user()->isGuru())
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined') return;

    Chart.defaults.font.family = "'Plus Jakarta Sans', system-ui, -apple-system, sans-serif";
    Chart.defaults.color = '#1A241E';

    const predikatColors = ['#2F5F43', '#528265', '#F2D34F', '#C9972C', '#9B2C2C'];

    function renderBarChart(canvasId, labels, data, yLabel, maxVal) {
        const el = document.getElementById(canvasId);
        if (!el) return;

        new Chart(el, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: yLabel,
                    data: data,
                    backgroundColor: '#2F5F43',
                    hoverBackgroundColor: '#244A34',
                    borderRadius: 6,
                    maxBarThickness: 46
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#536057', font: { weight: 600 } }
                    },
                    y: {
                        beginAtZero: true,
                        max: maxVal || undefined,
                        grid: { color: '#ECEEE4' },
                        ticks: { color: '#536057', precision: maxVal ? 0 : 0 }
                    }
                }
            }
        });
    }

    function renderPredikatChart(canvasId, predikat) {
        const el = document.getElementById(canvasId);
        if (!el) return;

        new Chart(el, {
            type: 'doughnut',
            data: {
                labels: predikat.labels,
                datasets: [{
                    data: predikat.data,
                    backgroundColor: predikatColors,
                    borderColor: '#FFFFFF',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            padding: 12,
                            color: '#1A241E',
                            font: { size: 12, weight: 500 }
                        }
                    }
                }
            }
        });
    }

    @if(auth()->user()->isAdmin())
        renderBarChart('adminKelasChart', @json($chartKelas['labels']), @json($chartKelas['data']), 'Jumlah Siswa');
        renderPredikatChart('adminPredikatChart', @json($chartPredikat));
    @elseif(auth()->user()->isGuru())
        renderBarChart('guruMapelChart', @json($chartMapel['labels']), @json($chartMapel['data']), 'Rata-rata Nilai', 100);
        renderPredikatChart('guruPredikatChart', @json($chartPredikat));
    @endif
});
</script>
@endpush
@endif

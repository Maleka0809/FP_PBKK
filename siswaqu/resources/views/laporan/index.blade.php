@extends('layouts.app')

@section('title', 'Laporan Akademik PDF')
@section('page_title', 'Pusat Laporan Akademik (PDF)')
@section('page_subtitle', 'Cetak dan unduh laporan data akademik dalam format PDF')

@section('content')
<div class="row g-4">
    @if(auth()->user()->isAdmin())
        <!-- FR-030: Daftar siswa per kelas -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body d-flex flex-column justify-content-between p-4">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="badge bg-primary">Kesiswaan</span>
                            <h2 class="h6 fw-bold mb-0">Daftar Siswa per Kelas</h2>
                        </div>
                        <p class="text-muted small">Cetak laporan daftar biodata siswa yang dikelompokkan berdasarkan kelas dan tahun ajaran.</p>
                    </div>

                    <form action="{{ route('laporan.siswa-kelas') }}" method="GET" class="mt-3">
                        <div class="mb-3">
                            <label class="form-label small fw-medium">Pilih Kelas</label>
                            <select name="kelas_id" class="form-select form-select-sm">
                                <option value="">Semua Kelas</option>
                                @foreach($daftarKelas as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama_kelas }} ({{ $k->tahun_ajaran }}) — {{ $k->siswa_count }} Siswa</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-danger btn-sm w-100">
                            <i class="bi bi-file-earmark-pdf-fill me-1"></i> Unduh PDF Daftar Siswa per Kelas
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- FR-031: Daftar guru dan mata pelajaran yang diampu -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body d-flex flex-column justify-content-between p-4">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="badge bg-success">Tenaga Pendidik</span>
                            <h2 class="h6 fw-bold mb-0">Daftar Guru & Mata Pelajaran yang Diampu</h2>
                        </div>
                        <p class="text-muted small">Cetak laporan seluruh data guru beserta rincian kode dan nama mata pelajaran yang diampu masing-masing guru.</p>
                    </div>

                    <div class="mt-3">
                        <a href="{{ route('laporan.guru-mapel') }}" class="btn btn-danger btn-sm w-100">
                            <i class="bi bi-file-earmark-pdf-fill me-1"></i> Unduh PDF Daftar Guru & Mapel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if(auth()->user()->hasRole('admin', 'guru'))
        <!-- FR-032: Rekap nilai per mata pelajaran -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body d-flex flex-column justify-content-between p-4">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="badge bg-warning text-dark">Rekap Mapel</span>
                            <h2 class="h6 fw-bold mb-0">Rekap Nilai per Mata Pelajaran</h2>
                        </div>
                        <p class="text-muted small">
                            {{ auth()->user()->isGuru()
                                ? 'Cetak rekapitulasi nilai siswa untuk mata pelajaran yang Anda ampu.'
                                : 'Cetak rekapitulasi nilai seluruh siswa berdasarkan mata pelajaran.' }}
                        </p>
                    </div>

                    <form action="{{ route('laporan.nilai-mapel') }}" method="GET" class="mt-3">
                        <div class="mb-3">
                            <label class="form-label small fw-medium">Pilih Mata Pelajaran</label>
                            <select name="mapel_id" class="form-select form-select-sm">
                                <option value="">{{ auth()->user()->isGuru() ? 'Semua Mapel yang Saya Ampu' : 'Semua Mata Pelajaran' }}</option>
                                @foreach($daftarMapel as $m)
                                    <option value="{{ $m->id }}">{{ $m->kode_mapel }} — {{ $m->nama_mapel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-danger btn-sm w-100" @disabled(auth()->user()->isGuru() && $daftarMapel->isEmpty())>
                            <i class="bi bi-file-earmark-pdf-fill me-1"></i> Unduh PDF Rekap Nilai Mapel
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif

    @if(auth()->user()->isAdmin())
        <!-- FR-033 (Admin): Rekap nilai per siswa -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body d-flex flex-column justify-content-between p-4">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="badge bg-warning text-dark">Transkrip Siswa</span>
                            <h2 class="h6 fw-bold mb-0">Rekap Nilai per Siswa</h2>
                        </div>
                        <p class="text-muted small">Cetak laporan transkrip/rekap nilai seluruh mata pelajaran untuk satu siswa tertentu.</p>
                    </div>

                    <form action="{{ route('laporan.nilai-siswa') }}" method="GET" class="mt-3">
                        <div class="mb-3">
                            <label class="form-label small fw-medium">Pilih Siswa <span class="text-danger">*</span></label>
                            <select name="siswa_id" class="form-select form-select-sm" required>
                                <option value="">-- Pilih Siswa --</option>
                                @foreach($daftarSiswa as $s)
                                    <option value="{{ $s->id }}">[{{ $s->kelas?->nama_kelas }}] {{ $s->nama }} ({{ $s->nis }})</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-danger btn-sm w-100">
                            <i class="bi bi-file-earmark-pdf-fill me-1"></i> Unduh PDF Rekap Nilai Siswa
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif

    @if(auth()->user()->isSiswa())
        <!-- FR-033 (Siswa): Rekap nilai sendiri -->
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-body p-4 text-center">
                    <div class="text-danger mb-2">
                        <i class="bi bi-file-earmark-pdf-fill" style="font-size: 2.5rem;"></i>
                    </div>
                    <h2 class="h5 fw-bold">Rekap Nilai Akademik Saya</h2>
                    <p class="text-muted small mb-4">Unduh dokumen resmi rekapitulasi nilai seluruh mata pelajaran milik Anda dalam format PDF.</p>
                    <a href="{{ route('laporan.nilai-siswa') }}" class="btn btn-danger px-4">
                        <i class="bi bi-download me-1"></i> Unduh PDF Rekap Nilai Saya
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

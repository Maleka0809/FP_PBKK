@extends('layouts.app')

@section('title', 'Data Diri Siswa')
@section('page_title', 'Data Diri Siswa')
@section('page_subtitle', 'Informasi biodata akademik dan kelas Anda')

@section('content')
@if(!$siswa)
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle-fill me-1"></i>
        Akun Anda belum dihubungkan dengan profil Siswa. Silakan hubungi Administrator sekolah.
    </div>
@else
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 mb-0 fw-bold"><i class="bi bi-person-vcard me-2 text-primary"></i>Biodata Siswa</h2>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-5 text-muted">NIS</dt>
                        <dd class="col-sm-7"><code>{{ $siswa->nis }}</code></dd>

                        <dt class="col-sm-5 text-muted">Nama Lengkap</dt>
                        <dd class="col-sm-7 fw-bold">{{ $siswa->nama }}</dd>

                        <dt class="col-sm-5 text-muted">Kelas Aktif</dt>
                        <dd class="col-sm-7">
                            <span class="badge bg-primary">{{ $siswa->kelas?->nama_kelas }}</span>
                            <span class="text-muted small ms-1">({{ $siswa->kelas?->tahun_ajaran }})</span>
                        </dd>

                        <dt class="col-sm-5 text-muted">Jenis Kelamin</dt>
                        <dd class="col-sm-7">{{ $siswa->jenis_kelamin_label }}</dd>

                        <dt class="col-sm-5 text-muted">Tanggal Lahir</dt>
                        <dd class="col-sm-7">{{ $siswa->tanggal_lahir?->format('d F Y') }}</dd>

                        <dt class="col-sm-5 text-muted">Alamat</dt>
                        <dd class="col-sm-7">{{ $siswa->alamat }}</dd>

                        <dt class="col-sm-5 text-muted">Email Akun</dt>
                        <dd class="col-sm-7">{{ auth()->user()->email }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 mb-0 fw-bold"><i class="bi bi-award me-2 text-success"></i>Ringkasan Akademik</h2>
                    <a href="{{ route('nilai.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua Nilai</a>
                </div>
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <p class="text-muted small">Anda tercatat aktif di kelas <strong>{{ $siswa->kelas?->nama_kelas }}</strong> tahun ajaran <strong>{{ $siswa->kelas?->tahun_ajaran }}</strong> dengan total <strong>{{ $siswa->nilai->count() }}</strong> nilai mata pelajaran yang telah diinput oleh guru pengampu.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <a href="{{ route('nilai.index') }}" class="btn btn-primary">
                            <i class="bi bi-card-checklist me-1"></i> Lihat Daftar Nilai Saya
                        </a>
                        <a href="{{ route('laporan.nilai-siswa') }}" class="btn btn-danger">
                            <i class="bi bi-file-earmark-pdf me-1"></i> Unduh PDF Nilai Saya
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

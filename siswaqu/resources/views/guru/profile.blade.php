@extends('layouts.app')

@section('title', 'Data Diri Guru')
@section('page_title', 'Data Diri Guru')
@section('page_subtitle', 'Informasi profil pengajar dan mata pelajaran yang Anda ampu')

@section('content')
@if(!$guru)
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle-fill me-1"></i>
        Akun Anda belum dihubungkan dengan data profil Guru. Silakan hubungi Administrator.
    </div>
@else
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 mb-0 fw-bold"><i class="bi bi-person-badge me-2 text-primary"></i>Biodata Guru</h2>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-5 text-muted">NIP</dt>
                        <dd class="col-sm-7"><code>{{ $guru->nip }}</code></dd>

                        <dt class="col-sm-5 text-muted">Nama Lengkap</dt>
                        <dd class="col-sm-7 fw-semibold">{{ $guru->nama }}</dd>

                        <dt class="col-sm-5 text-muted">Jenis Kelamin</dt>
                        <dd class="col-sm-7">{{ $guru->jenis_kelamin_label }}</dd>

                        <dt class="col-sm-5 text-muted">Telepon</dt>
                        <dd class="col-sm-7">{{ $guru->telepon ?: '-' }}</dd>

                        <dt class="col-sm-5 text-muted">Email Login</dt>
                        <dd class="col-sm-7">{{ auth()->user()->email }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 mb-0 fw-bold"><i class="bi bi-journal-bookmark me-2 text-success"></i>Mata Pelajaran yang Diampu</h2>
                    <span class="badge bg-success">{{ $guru->mapel->count() }} Mapel</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Mata Pelajaran</th>
                                <th class="text-center">Nilai Terinput</th>
                                <th class="text-end">Aksi Cepat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($guru->mapel as $m)
                                <tr>
                                    <td><code>{{ $m->kode_mapel }}</code></td>
                                    <td class="fw-semibold">{{ $m->nama_mapel }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-primary rounded-pill">{{ $m->nilai_count }}</span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('nilai.create', ['mapel_id' => $m->id]) }}" class="btn btn-sm btn-primary">
                                            <i class="bi bi-plus-lg"></i> Input Nilai
                                        </a>
                                        <a href="{{ route('laporan.nilai-mapel', ['mapel_id' => $m->id]) }}" class="btn btn-sm btn-outline-danger" title="Unduh PDF">
                                            <i class="bi bi-file-earmark-pdf"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Anda belum ditugaskan mengampu mata pelajaran.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

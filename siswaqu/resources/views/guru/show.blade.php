@extends('layouts.app')

@section('title', 'Detail Guru')
@section('page_title', 'Detail Guru: ' . $guru->nama)
@section('page_subtitle', 'NIP: ' . $guru->nip)

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center">
    <a href="{{ route('guru.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('guru.edit', $guru) }}" class="btn btn-sm btn-primary">
            <i class="bi bi-pencil me-1"></i> Ubah Data Guru
        </a>
    @endif
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header bg-white py-3">
                <h2 class="h6 mb-0 fw-bold">Informasi Profil Guru</h2>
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

                    <dt class="col-sm-5 text-muted">Email Akun</dt>
                    <dd class="col-sm-7">{{ $guru->user?->email ?: 'Belum terhubung' }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 mb-0 fw-bold">Mata Pelajaran yang Diampu</h2>
                <span class="badge bg-primary">{{ $guru->mapel->count() }} Mapel</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Mata Pelajaran</th>
                            <th class="text-center">Data Nilai</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($guru->mapel as $m)
                            <tr>
                                <td><code>{{ $m->kode_mapel }}</code></td>
                                <td class="fw-medium">{{ $m->nama_mapel }}</td>
                                <td class="text-center">{{ $m->nilai_count }}</td>
                                <td class="text-end">
                                    <a href="{{ route('nilai.index', ['mapel_id' => $m->id]) }}" class="btn btn-sm btn-outline-primary">
                                        Lihat Nilai
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum mengampu mata pelajaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

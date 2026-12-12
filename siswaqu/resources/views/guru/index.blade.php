@extends('layouts.app')

@section('title', 'Data Guru')
@section('page_title', 'Manajemen Data Guru')
@section('page_subtitle', 'Kelola data guru dan penugasan mata pelajaran')

@section('content')
<div class="card">
    <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
        <form action="{{ route('guru.index') }}" method="GET" class="d-flex gap-2">
            <div class="input-group input-group-sm" style="width: 260px;">
                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari NIP, nama, telepon...">
            </div>
            <button type="submit" class="btn btn-sm btn-secondary">Cari</button>
            @if($search !== '')
                <a href="{{ route('guru.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </form>

        <a href="{{ route('guru.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Guru
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>NIP</th>
                    <th>Nama Guru</th>
                    <th>L/P</th>
                    <th>Telepon</th>
                    <th>Akun Login</th>
                    <th class="text-center">Mapel</th>
                    <th class="text-end" style="width: 160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($guruList as $index => $g)
                    <tr>
                        <td>{{ $guruList->firstItem() + $index }}</td>
                        <td><code>{{ $g->nip }}</code></td>
                        <td class="fw-semibold">{{ $g->nama }}</td>
                        <td>{{ $g->jenis_kelamin }}</td>
                        <td>{{ $g->telepon ?: '-' }}</td>
                        <td class="small">
                            @if($g->user)
                                <span class="badge bg-success-subtle text-success border border-success-subtle">{{ $g->user->email }}</span>
                            @else
                                <span class="text-muted">Belum ada akun</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="badge bg-primary rounded-pill">{{ $g->mapel_count }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('guru.show', $g) }}" class="btn btn-sm btn-outline-secondary" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('guru.edit', $g) }}" class="btn btn-sm btn-outline-primary" title="Ubah">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('guru.destroy', $g) }}" method="POST" class="d-inline" data-confirm="Hapus data guru {{ $g->nama }}?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada data guru yang ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($guruList->hasPages())
        <div class="card-footer bg-white">
            {{ $guruList->links() }}
        </div>
    @endif
</div>
@endsection

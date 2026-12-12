@extends('layouts.app')

@section('title', 'Data Pengguna')
@section('page_title', 'Data Pengguna')
@section('page_subtitle', 'Kelola akun login dan pembagian role pengguna (Admin, Guru, Siswa)')

@section('content')
<div class="card">
    <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
        <form action="{{ route('users.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <div class="input-group input-group-sm" style="width: 240px;">
                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nama atau email...">
            </div>
            <select name="role" class="form-select form-select-sm" style="width: 150px;" onchange="this.form.submit()">
                <option value="">Semua Role</option>
                <option value="admin" @selected($role === 'admin')>Admin</option>
                <option value="guru" @selected($role === 'guru')>Guru</option>
                <option value="siswa" @selected($role === 'siswa')>Siswa</option>
            </select>
            <button type="submit" class="btn btn-sm btn-secondary">Filter</button>
            @if($search !== '' || $role !== '')
                <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </form>

        <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Pengguna
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama Pengguna</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Terhubung Dengan</th>
                    <th class="text-end" style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $index => $u)
                    <tr>
                        <td>{{ $users->firstItem() + $index }}</td>
                        <td class="fw-medium">{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>
                            @php
                                $badge = match($u->role) {
                                    'admin' => 'bg-primary',
                                    'guru' => 'bg-success',
                                    default => 'bg-info text-dark',
                                };
                            @endphp
                            <span class="badge {{ $badge }} text-uppercase">{{ $u->role }}</span>
                        </td>
                        <td class="small">
                            @if($u->guru)
                                <span class="text-success"><i class="bi bi-person-workspace me-1"></i>Guru: {{ $u->guru->nama }} ({{ $u->guru->nip }})</span>
                            @elseif($u->siswa)
                                <span class="text-primary"><i class="bi bi-mortarboard me-1"></i>Siswa: {{ $u->siswa->nama }} ({{ $u->siswa->kelas?->nama_kelas }})</span>
                            @elseif($u->isAdmin())
                                <span class="text-muted">Administrator Sistem</span>
                            @else
                                <span class="text-warning"><i class="bi bi-exclamation-circle me-1"></i>Belum terhubung ke profil</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('users.edit', $u) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if($u->id !== auth()->id())
                                <form action="{{ route('users.destroy', $u) }}" method="POST" class="d-inline" data-confirm="Hapus akun pengguna {{ $u->name }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada data pengguna yang ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
        <div class="card-footer bg-white">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection

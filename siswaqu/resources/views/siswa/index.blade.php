@extends('layouts.app')

@section('title', 'Data Siswa')
@section('page_title', auth()->user()->isAdmin() ? 'Manajemen Data Siswa' : 'Daftar Siswa')
@section('page_subtitle', 'Daftar siswa aktif beserta penempatan kelas')

@section('content')
<div class="card">
    <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
        <form action="{{ route('siswa.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <div class="input-group input-group-sm" style="width: 240px;">
                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari NIS, nama, alamat...">
            </div>
            <select name="kelas_id" class="form-select form-select-sm" style="width: 180px;" onchange="this.form.submit()">
                <option value="">Semua Kelas</option>
                @foreach($daftarKelas as $k)
                    <option value="{{ $k->id }}" @selected((string)$kelasId === (string)$k->id)>{{ $k->nama_kelas }} ({{ $k->tahun_ajaran }})</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-secondary">Filter</button>
            @if($search !== '' || $kelasId !== '')
                <a href="{{ route('siswa.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </form>

        @if(auth()->user()->isAdmin())
            <a href="{{ route('siswa.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Siswa
            </a>
        @endif
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>L/P</th>
                    <th>Tanggal Lahir</th>
                    @if(auth()->user()->isAdmin())
                        <th>Akun Login</th>
                    @endif
                    <th class="text-end" style="width: 160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($siswaList as $index => $s)
                    <tr>
                        <td>{{ $siswaList->firstItem() + $index }}</td>
                        <td><code>{{ $s->nis }}</code></td>
                        <td class="fw-semibold">{{ $s->nama }}</td>
                        <td><span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $s->kelas?->nama_kelas }}</span></td>
                        <td>{{ $s->jenis_kelamin }}</td>
                        <td>{{ $s->tanggal_lahir?->format('d/m/Y') }}</td>
                        @if(auth()->user()->isAdmin())
                            <td class="small">
                                @if($s->user)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">{{ $s->user->email }}</span>
                                @else
                                    <span class="text-muted">Belum ada akun</span>
                                @endif
                            </td>
                        @endif
                        <td class="text-end">
                            <a href="{{ route('siswa.show', $s) }}" class="btn btn-sm btn-outline-secondary" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('siswa.edit', $s) }}" class="btn btn-sm btn-outline-primary" title="Ubah">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('siswa.destroy', $s) }}" method="POST" class="d-inline" data-confirm="Hapus data siswa {{ $s->nama }}? Seluruh data nilai milik siswa ini juga akan ikut terhapus.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada data siswa yang ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($siswaList->hasPages())
        <div class="card-footer bg-white">
            {{ $siswaList->links() }}
        </div>
    @endif
</div>
@endsection

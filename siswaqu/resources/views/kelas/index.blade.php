@extends('layouts.app')

@section('title', 'Data Kelas')
@section('page_title', auth()->user()->isAdmin() ? 'Manajemen Data Kelas' : 'Daftar Kelas')
@section('page_subtitle', 'Daftar kelas beserta tahun ajaran dan jumlah siswa aktif')

@section('content')
<div class="card">
    <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
        <form action="{{ route('kelas.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <div class="input-group input-group-sm" style="width: 220px;">
                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nama kelas...">
            </div>
            <select name="tahun_ajaran" class="form-select form-select-sm" style="width: 170px;" onchange="this.form.submit()">
                <option value="">Semua Tahun Ajaran</option>
                @foreach($daftarTahun as $th)
                    <option value="{{ $th }}" @selected($tahun === $th)>{{ $th }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-secondary">Filter</button>
            @if($search !== '' || $tahun !== '')
                <a href="{{ route('kelas.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </form>

        @if(auth()->user()->isAdmin())
            <a href="{{ route('kelas.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Kelas
            </a>
        @endif
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama Kelas</th>
                    <th>Tahun Ajaran</th>
                    <th class="text-center">Jumlah Siswa</th>
                    <th class="text-end" style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kelasList as $index => $k)
                    <tr>
                        <td>{{ $kelasList->firstItem() + $index }}</td>
                        <td class="fw-semibold">{{ $k->nama_kelas }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $k->tahun_ajaran }}</span></td>
                        <td class="text-center">
                            <span class="badge {{ $k->siswa_count > 0 ? 'bg-primary' : 'bg-secondary' }} rounded-pill">
                                {{ $k->siswa_count }} Siswa
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('kelas.show', $k) }}" class="btn btn-sm btn-outline-secondary" title="Lihat Siswa">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('kelas.edit', $k) }}" class="btn btn-sm btn-outline-primary" title="Ubah">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('kelas.destroy', $k) }}" method="POST" class="d-inline" data-confirm="Hapus kelas {{ $k->nama_kelas }}?">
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
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada data kelas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($kelasList->hasPages())
        <div class="card-footer bg-white">
            {{ $kelasList->links() }}
        </div>
    @endif
</div>
@endsection

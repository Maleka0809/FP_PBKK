@extends('layouts.app')

@section('title', 'Mata Pelajaran')
@section('page_title', auth()->user()->isAdmin() ? 'Manajemen Mata Pelajaran' : 'Daftar Mata Pelajaran')
@section('page_subtitle', 'Daftar mata pelajaran beserta guru pengampu')

@section('content')
@if(auth()->user()->isGuru() && $myMapel)
    <div class="card mb-4 border-success">
        <div class="card-header bg-success text-white py-3 d-flex justify-content-between align-items-center">
            <h2 class="h6 mb-0 fw-bold"><i class="bi bi-check2-circle me-2"></i>Mata Pelajaran yang Saya Ampu</h2>
            <span class="badge bg-light text-success">{{ $myMapel->count() }} Mapel</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Mata Pelajaran</th>
                        <th class="text-center">Jumlah Nilai</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($myMapel as $mm)
                        <tr>
                            <td><code>{{ $mm->kode_mapel }}</code></td>
                            <td class="fw-semibold">{{ $mm->nama_mapel }}</td>
                            <td class="text-center"><span class="badge bg-primary rounded-pill">{{ $mm->nilai_count }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('mapel.show', $mm) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                <a href="{{ route('nilai.index', ['mapel_id' => $mm->id]) }}" class="btn btn-sm btn-primary">Kelola Nilai</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-3 text-muted">Anda belum memiliki mata pelajaran yang diampu.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif

<div class="card">
    <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
        <form action="{{ route('mapel.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <div class="input-group input-group-sm" style="width: 220px;">
                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari kode atau nama...">
            </div>
            <select name="guru_id" class="form-select form-select-sm" style="width: 210px;" onchange="this.form.submit()">
                <option value="">Semua Guru Pengampu</option>
                @foreach($daftarGuru as $g)
                    <option value="{{ $g->id }}" @selected((string)$guruId === (string)$g->id)>{{ $g->nama }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-secondary">Filter</button>
            @if($search !== '' || $guruId !== '')
                <a href="{{ route('mapel.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </form>

        @if(auth()->user()->isAdmin())
            <a href="{{ route('mapel.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Mapel
            </a>
        @endif
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Kode Mapel</th>
                    <th>Nama Mata Pelajaran</th>
                    <th>Guru Pengampu</th>
                    <th class="text-center">Jumlah Nilai</th>
                    <th class="text-end" style="width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mapelList as $index => $m)
                    @php
                        $isOwnMapel = auth()->user()->isGuru() && auth()->user()->guru && auth()->user()->guru->id === $m->guru_id;
                    @endphp
                    <tr>
                        <td>{{ $mapelList->firstItem() + $index }}</td>
                        <td><code>{{ $m->kode_mapel }}</code></td>
                        <td class="fw-semibold">
                            {{ $m->nama_mapel }}
                            @if($isOwnMapel)
                                <span class="badge bg-success ms-1">Diampu Anda</span>
                            @endif
                        </td>
                        <td>{{ $m->guru?->nama ?? '-' }}</td>
                        <td class="text-center">
                            <span class="badge bg-secondary rounded-pill">{{ $m->nilai_count }}</span>
                        </td>
                        <td class="text-end">
                            @if(auth()->user()->isAdmin() || $isOwnMapel)
                                <a href="{{ route('mapel.show', $m) }}" class="btn btn-sm btn-outline-secondary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                            @endif
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('mapel.edit', $m) }}" class="btn btn-sm btn-outline-primary" title="Ubah">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('mapel.destroy', $m) }}" method="POST" class="d-inline" data-confirm="Hapus mata pelajaran {{ $m->nama_mapel }}? Seluruh data nilai terkait mata pelajaran ini juga akan ikut terhapus.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @elseif(!$isOwnMapel)
                                <span class="text-muted small">Lihat saja</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada data mata pelajaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($mapelList->hasPages())
        <div class="card-footer bg-white">
            {{ $mapelList->links() }}
        </div>
    @endif
</div>
@endsection

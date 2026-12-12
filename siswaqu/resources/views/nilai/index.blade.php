@extends('layouts.app')

@section('title', 'Data Nilai')
@section('page_title', auth()->user()->isGuru() ? 'Kelola Nilai Mata Pelajaran Diampu' : 'Manajemen Data Nilai')
@section('page_subtitle', 'Input, ubah, dan kelola nilai akademik siswa per mata pelajaran (rentang 0–100)')

@section('content')
<div class="card">
    <div class="card-header bg-white py-3 d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-2">
        <form action="{{ route('nilai.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <div class="input-group input-group-sm" style="width: 210px;">
                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nama / NIS siswa...">
            </div>

            <select name="mapel_id" class="form-select form-select-sm" style="width: 220px;" onchange="this.form.submit()">
                <option value="">{{ auth()->user()->isGuru() ? 'Semua Mapel Saya' : 'Semua Mata Pelajaran' }}</option>
                @foreach($daftarMapel as $m)
                    <option value="{{ $m->id }}" @selected($mapelId === (string)$m->id)>
                        {{ $m->kode_mapel }} — {{ $m->nama_mapel }}
                    </option>
                @endforeach
            </select>

            <select name="kelas_id" class="form-select form-select-sm" style="width: 160px;" onchange="this.form.submit()">
                <option value="">Semua Kelas</option>
                @foreach($daftarKelas as $k)
                    <option value="{{ $k->id }}" @selected($kelasId === (string)$k->id)>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-sm btn-secondary">Filter</button>
            @if($search !== '' || $mapelId !== '' || $kelasId !== '')
                <a href="{{ route('nilai.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </form>

        <div class="d-flex gap-2">
            @if($mapelId !== '')
                <a href="{{ route('laporan.nilai-mapel', ['mapel_id' => $mapelId]) }}" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-file-earmark-pdf me-1"></i> PDF Mapel Ini
                </a>
            @endif
            <a href="{{ route('nilai.create', $mapelId !== '' ? ['mapel_id' => $mapelId] : []) }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Input Nilai
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 55px;">No</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Mata Pelajaran</th>
                    <th>Guru Pengampu</th>
                    <th class="text-center">Nilai</th>
                    <th class="text-center">Predikat</th>
                    <th class="text-end" style="width: 130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($nilaiList as $index => $n)
                    <tr>
                        <td>{{ $nilaiList->firstItem() + $index }}</td>
                        <td><code>{{ $n->siswa?->nis }}</code></td>
                        <td class="fw-semibold">{{ $n->siswa?->nama }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $n->siswa?->kelas?->nama_kelas }}</span></td>
                        <td>
                            <span class="fw-medium">{{ $n->mapel?->nama_mapel }}</span>
                            <small class="text-muted d-block">{{ $n->mapel?->kode_mapel }}</small>
                        </td>
                        <td class="small text-muted">{{ $n->mapel?->guru?->nama }}</td>
                        <td class="text-center fw-bold fs-6">{{ $n->nilai_formatted }}</td>
                        <td class="text-center">
                            <span class="badge {{ $n->predikat_badge_class }}">{{ $n->predikat }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('nilai.edit', $n) }}" class="btn btn-sm btn-outline-primary" title="Ubah Nilai">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('nilai.destroy', $n) }}" method="POST" class="d-inline" data-confirm="Hapus nilai {{ $n->mapel?->nama_mapel }} milik {{ $n->siswa?->nama }}?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Nilai">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">Belum ada data nilai yang ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($nilaiList->hasPages())
        <div class="card-footer bg-white">
            {{ $nilaiList->links() }}
        </div>
    @endif
</div>
@endsection

@extends('layouts.app')

@section('title', 'Detail Mata Pelajaran')
@section('page_title', $mapel->nama_mapel . ' (' . $mapel->kode_mapel . ')')
@section('page_subtitle', 'Guru Pengampu: ' . ($mapel->guru?->nama ?? '-'))

@section('content')
<div class="mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <a href="{{ route('mapel.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    <div class="d-flex gap-2">
        <a href="{{ route('nilai.create', ['mapel_id' => $mapel->id]) }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Input Nilai Mapel Ini
        </a>
        <a href="{{ route('laporan.nilai-mapel', ['mapel_id' => $mapel->id]) }}" class="btn btn-sm btn-danger">
            <i class="bi bi-file-earmark-pdf me-1"></i> Unduh PDF Nilai
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h2 class="h6 mb-0 fw-bold">Daftar Nilai Siswa — {{ $mapel->nama_mapel }}</h2>
        <span class="badge bg-primary">{{ $mapel->nilai->count() }} Nilai</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th class="text-center">Nilai</th>
                    <th class="text-center">Predikat</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mapel->nilai as $idx => $n)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td><code>{{ $n->siswa?->nis }}</code></td>
                        <td class="fw-medium">{{ $n->siswa?->nama }}</td>
                        <td>{{ $n->siswa?->kelas?->nama_kelas }}</td>
                        <td class="text-center fw-bold">{{ $n->nilai_formatted }}</td>
                        <td class="text-center">
                            <span class="badge {{ $n->predikat_badge_class }}">{{ $n->predikat }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('nilai.edit', $n) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i> Ubah
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada nilai yang diinput pada mata pelajaran ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

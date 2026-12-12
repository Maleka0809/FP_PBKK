@extends('layouts.app')

@section('title', 'Daftar Nilai Saya')
@section('page_title', 'Daftar Nilai Akademik Saya')
@section('page_subtitle', $siswa ? $siswa->nama . ' (NIS: ' . $siswa->nis . ' • Kelas: ' . ($siswa->kelas?->nama_kelas ?? '-') . ')' : 'Portal Nilai Siswa')

@section('content')
@if(!$siswa)
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle-fill me-1"></i>
        Akun Anda belum terhubung dengan data profil Siswa. Silakan hubungi Administrator.
    </div>
@else
    <div class="card">
        <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <form action="{{ route('nilai.index') }}" method="GET" class="d-flex gap-2">
                <div class="input-group input-group-sm" style="width: 250px;">
                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari mata pelajaran...">
                </div>
                <button type="submit" class="btn btn-sm btn-secondary">Cari</button>
                @if($search !== '')
                    <a href="{{ route('nilai.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>

            <a href="{{ route('laporan.nilai-siswa') }}" class="btn btn-danger btn-sm">
                <i class="bi bi-file-earmark-pdf me-1"></i> Unduh PDF Rekap Nilai Saya
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Kode Mapel</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru Pengampu</th>
                        <th class="text-center">Nilai</th>
                        <th class="text-center">Predikat</th>
                        <th>Terakhir Diperbarui</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($nilaiList as $idx => $n)
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td><code>{{ $n->mapel?->kode_mapel }}</code></td>
                            <td class="fw-semibold">{{ $n->mapel?->nama_mapel }}</td>
                            <td>{{ $n->mapel?->guru?->nama ?? '-' }}</td>
                            <td class="text-center fw-bold fs-6">{{ $n->nilai_formatted }}</td>
                            <td class="text-center">
                                <span class="badge {{ $n->predikat_badge_class }}">{{ $n->predikat }}</span>
                            </td>
                            <td class="small text-muted">{{ $n->updated_at?->format('d M Y, H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada nilai yang tercatat untuk Anda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection

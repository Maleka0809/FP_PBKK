@extends('layouts.app')

@section('title', 'Detail Kelas ' . $kelas->nama_kelas)
@section('page_title', 'Detail Kelas: ' . $kelas->nama_kelas)
@section('page_subtitle', 'Tahun Ajaran ' . $kelas->tahun_ajaran)

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center">
    <a href="{{ route('kelas.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Kelas
    </a>
    @if(auth()->user()->isAdmin())
        <div class="d-flex gap-2">
            <a href="{{ route('laporan.siswa-kelas', ['kelas_id' => $kelas->id]) }}" class="btn btn-sm btn-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i> Unduh PDF Siswa Kelas Ini
            </a>
            <a href="{{ route('kelas.edit', $kelas) }}" class="btn btn-sm btn-primary">
                <i class="bi bi-pencil me-1"></i> Ubah Kelas
            </a>
        </div>
    @endif
</div>

<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h2 class="h6 mb-0 fw-bold">Daftar Siswa di Kelas {{ $kelas->nama_kelas }}</h2>
        <span class="badge bg-primary">{{ $kelas->siswa->count() }} Siswa</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Jenis Kelamin</th>
                    <th>Tanggal Lahir</th>
                    <th class="text-end">Detail</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kelas->siswa as $idx => $s)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td><code>{{ $s->nis }}</code></td>
                        <td class="fw-medium">{{ $s->nama }}</td>
                        <td>{{ $s->jenis_kelamin_label }}</td>
                        <td>{{ $s->tanggal_lahir?->format('d/m/Y') }}</td>
                        <td class="text-end">
                            <a href="{{ route('siswa.show', $s) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada siswa yang ditempatkan di kelas ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Detail Siswa')
@section('page_title', 'Detail Siswa: ' . $siswa->nama)
@section('page_subtitle', 'NIS: ' . $siswa->nis . ' • Kelas: ' . ($siswa->kelas?->nama_kelas ?? '-'))

@section('content')
<div class="mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <a href="{{ route('siswa.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    <div class="d-flex gap-2">
        @if(auth()->user()->isAdmin() || (auth()->user()->isSiswa() && auth()->user()->siswa?->id === $siswa->id))
            <a href="{{ route('laporan.nilai-siswa', ['siswa_id' => $siswa->id]) }}" class="btn btn-sm btn-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i> Unduh PDF Nilai Siswa
            </a>
        @endif
        @if(auth()->user()->isAdmin())
            <a href="{{ route('siswa.edit', $siswa) }}" class="btn btn-sm btn-primary">
                <i class="bi bi-pencil me-1"></i> Ubah Data Siswa
            </a>
        @endif
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header bg-white py-3">
                <h2 class="h6 mb-0 fw-bold">Biodata Siswa</h2>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5 text-muted">NIS</dt>
                    <dd class="col-sm-7"><code>{{ $siswa->nis }}</code></dd>

                    <dt class="col-sm-5 text-muted">Nama Lengkap</dt>
                    <dd class="col-sm-7 fw-semibold">{{ $siswa->nama }}</dd>

                    <dt class="col-sm-5 text-muted">Kelas</dt>
                    <dd class="col-sm-7">
                        <span class="badge bg-primary">{{ $siswa->kelas?->nama_kelas }}</span>
                        <small class="text-muted">({{ $siswa->kelas?->tahun_ajaran }})</small>
                    </dd>

                    <dt class="col-sm-5 text-muted">Jenis Kelamin</dt>
                    <dd class="col-sm-7">{{ $siswa->jenis_kelamin_label }}</dd>

                    <dt class="col-sm-5 text-muted">Tanggal Lahir</dt>
                    <dd class="col-sm-7">{{ $siswa->tanggal_lahir?->format('d F Y') }}</dd>

                    <dt class="col-sm-5 text-muted">Alamat</dt>
                    <dd class="col-sm-7">{{ $siswa->alamat }}</dd>

                    <dt class="col-sm-5 text-muted">Email Akun</dt>
                    <dd class="col-sm-7">{{ $siswa->user?->email ?: 'Belum terhubung' }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 mb-0 fw-bold">
                    {{ auth()->user()->isGuru() ? 'Nilai pada Mapel yang Anda Ampu' : 'Daftar Nilai Akademik' }}
                </h2>
                <span class="badge bg-primary">{{ $daftarNilai->count() }} Mapel</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Mata Pelajaran</th>
                            <th>Guru Pengampu</th>
                            <th class="text-center">Nilai</th>
                            <th class="text-center">Predikat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarNilai as $n)
                            <tr>
                                <td><code>{{ $n->mapel?->kode_mapel }}</code></td>
                                <td class="fw-medium">{{ $n->mapel?->nama_mapel }}</td>
                                <td class="small text-muted">{{ $n->mapel?->guru?->nama }}</td>
                                <td class="text-center fw-bold">{{ $n->nilai_formatted }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $n->predikat_badge_class }}">{{ $n->predikat }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada data nilai yang tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

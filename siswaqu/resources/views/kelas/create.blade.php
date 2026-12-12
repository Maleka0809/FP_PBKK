@extends('layouts.app')

@section('title', 'Tambah Kelas')
@section('page_title', 'Tambah Kelas Baru')
@section('page_subtitle', 'Tambahkan data kelas dan tahun ajaran')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('kelas.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="nama_kelas" class="form-label fw-medium">Nama Kelas <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kelas" id="nama_kelas" value="{{ old('nama_kelas') }}" class="form-control @error('nama_kelas') is-invalid @enderror" placeholder="Contoh: X IPA 1" required>
                    </div>

                    <div class="mb-4">
                        <label for="tahun_ajaran" class="form-label fw-medium">Tahun Ajaran <span class="text-danger">*</span></label>
                        <input type="text" name="tahun_ajaran" id="tahun_ajaran" value="{{ old('tahun_ajaran', '2026/2027') }}" class="form-control @error('tahun_ajaran') is-invalid @enderror" placeholder="Contoh: 2026/2027" required>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('kelas.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> Simpan Kelas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Tambah Mata Pelajaran')
@section('page_title', 'Tambah Mata Pelajaran')
@section('page_subtitle', 'Tambahkan mata pelajaran baru beserta guru pengampu')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('mapel.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="kode_mapel" class="form-label fw-medium">Kode Mata Pelajaran <span class="text-danger">*</span></label>
                        <input type="text" name="kode_mapel" id="kode_mapel" value="{{ old('kode_mapel') }}" class="form-control @error('kode_mapel') is-invalid @enderror" placeholder="Contoh: MTK-10" required>
                    </div>

                    <div class="mb-3">
                        <label for="nama_mapel" class="form-label fw-medium">Nama Mata Pelajaran <span class="text-danger">*</span></label>
                        <input type="text" name="nama_mapel" id="nama_mapel" value="{{ old('nama_mapel') }}" class="form-control @error('nama_mapel') is-invalid @enderror" placeholder="Contoh: Matematika Wajib" required>
                    </div>

                    <div class="mb-4">
                        <label for="guru_id" class="form-label fw-medium">Guru Pengampu <span class="text-danger">*</span></label>
                        <select name="guru_id" id="guru_id" class="form-select @error('guru_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Guru Pengampu --</option>
                            @foreach($daftarGuru as $g)
                                <option value="{{ $g->id }}" @selected(old('guru_id') == $g->id)>{{ $g->nama }} (NIP: {{ $g->nip }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('mapel.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> Simpan Mapel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

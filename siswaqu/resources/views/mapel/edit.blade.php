@extends('layouts.app')

@section('title', 'Ubah Mata Pelajaran')
@section('page_title', 'Ubah Mata Pelajaran')
@section('page_subtitle', 'Perbarui data mata pelajaran atau guru pengampu')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('mapel.update', $mapel) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="kode_mapel" class="form-label fw-medium">Kode Mata Pelajaran <span class="text-danger">*</span></label>
                        <input type="text" name="kode_mapel" id="kode_mapel" value="{{ old('kode_mapel', $mapel->kode_mapel) }}" class="form-control @error('kode_mapel') is-invalid @enderror" required>
                    </div>

                    <div class="mb-3">
                        <label for="nama_mapel" class="form-label fw-medium">Nama Mata Pelajaran <span class="text-danger">*</span></label>
                        <input type="text" name="nama_mapel" id="nama_mapel" value="{{ old('nama_mapel', $mapel->nama_mapel) }}" class="form-control @error('nama_mapel') is-invalid @enderror" required>
                    </div>

                    <div class="mb-4">
                        <label for="guru_id" class="form-label fw-medium">Guru Pengampu <span class="text-danger">*</span></label>
                        <select name="guru_id" id="guru_id" class="form-select @error('guru_id') is-invalid @enderror" required>
                            @foreach($daftarGuru as $g)
                                <option value="{{ $g->id }}" @selected(old('guru_id', $mapel->guru_id) == $g->id)>{{ $g->nama }} (NIP: {{ $g->nip }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('mapel.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

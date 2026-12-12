@extends('layouts.app')

@section('title', 'Ubah Nilai')
@section('page_title', 'Ubah Nilai Siswa')
@section('page_subtitle', 'Perbarui nilai siswa pada mata pelajaran terpilih')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('nilai.update', $nilai) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="mapel_id" class="form-label fw-medium">Mata Pelajaran <span class="text-danger">*</span></label>
                        <select name="mapel_id" id="mapel_id" class="form-select @error('mapel_id') is-invalid @enderror" required>
                            @foreach($daftarMapel as $m)
                                <option value="{{ $m->id }}" @selected(old('mapel_id', $nilai->mapel_id) == $m->id)>
                                    {{ $m->kode_mapel }} — {{ $m->nama_mapel }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="siswa_id" class="form-label fw-medium">Siswa <span class="text-danger">*</span></label>
                        <select name="siswa_id" id="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror" required>
                            @foreach($daftarSiswa as $s)
                                <option value="{{ $s->id }}" @selected(old('siswa_id', $nilai->siswa_id) == $s->id)>
                                    [{{ $s->kelas?->nama_kelas }}] {{ $s->nama }} (NIS: {{ $s->nis }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="nilai" class="form-label fw-medium">Nilai Akhir (0 – 100) <span class="text-danger">*</span></label>
                        <input type="number"
                               name="nilai"
                               id="nilai"
                               min="0"
                               max="100"
                               step="0.01"
                               value="{{ old('nilai', $nilai->nilai_formatted) }}"
                               class="form-control @error('nilai') is-invalid @enderror"
                               required>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('nilai.index') }}" class="btn btn-outline-secondary">Batal</a>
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

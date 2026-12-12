@extends('layouts.app')

@section('title', 'Input Nilai')
@section('page_title', 'Input Nilai Siswa')
@section('page_subtitle', 'Pilih mata pelajaran dan siswa, lalu masukkan nilai angka 0 sampai 100')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body p-4">
                @if($daftarMapel->isEmpty())
                    <div class="alert alert-warning mb-0">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        Tidak ada mata pelajaran yang tersedia untuk diinput nilainya.
                    </div>
                @else
                    <form action="{{ route('nilai.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="mapel_id" class="form-label fw-medium">Mata Pelajaran <span class="text-danger">*</span></label>
                            <select name="mapel_id" id="mapel_id" class="form-select @error('mapel_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Mata Pelajaran --</option>
                                @foreach($daftarMapel as $m)
                                    <option value="{{ $m->id }}" @selected(old('mapel_id', $selectedMapelId) == $m->id)>
                                        {{ $m->kode_mapel }} — {{ $m->nama_mapel }}
                                        @if(auth()->user()->isAdmin() && $m->guru)
                                            ({{ $m->guru->nama }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="siswa_id" class="form-label fw-medium">Siswa <span class="text-danger">*</span></label>
                            <select name="siswa_id" id="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Siswa --</option>
                                @foreach($daftarSiswa as $s)
                                    <option value="{{ $s->id }}" @selected(old('siswa_id', $selectedSiswaId) == $s->id)>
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
                                   value="{{ old('nilai') }}"
                                   class="form-control @error('nilai') is-invalid @enderror"
                                   placeholder="Masukkan angka 0 sampai 100"
                                   required>
                            <div class="form-text">Rentang nilai valid adalah 0 hingga 100. Satu siswa hanya memiliki satu nilai per mata pelajaran.</div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('nilai.index') }}" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i> Simpan Nilai
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

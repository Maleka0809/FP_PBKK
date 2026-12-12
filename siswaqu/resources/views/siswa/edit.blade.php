@extends('layouts.app')

@section('title', 'Ubah Siswa')
@section('page_title', 'Ubah Data Siswa')
@section('page_subtitle', 'Perbarui data biodata atau penempatan kelas siswa')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('siswa.update', $siswa) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nis" class="form-label fw-medium">NIS <span class="text-danger">*</span></label>
                            <input type="text" name="nis" id="nis" value="{{ old('nis', $siswa->nis) }}" class="form-control @error('nis') is-invalid @enderror" required>
                        </div>

                        <div class="col-md-6">
                            <label for="nama" class="form-label fw-medium">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                            <input type="text" name="nama" id="nama" value="{{ old('nama', $siswa->nama) }}" class="form-control @error('nama') is-invalid @enderror" required>
                        </div>

                        <div class="col-md-4">
                            <label for="kelas_id" class="form-label fw-medium">Penempatan Kelas <span class="text-danger">*</span></label>
                            <select name="kelas_id" id="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror" required>
                                @foreach($daftarKelas as $k)
                                    <option value="{{ $k->id }}" @selected(old('kelas_id', $siswa->kelas_id) == $k->id)>{{ $k->nama_kelas }} ({{ $k->tahun_ajaran }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="jenis_kelamin" class="form-label fw-medium">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select name="jenis_kelamin" id="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                                <option value="L" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) === 'L')>Laki-laki (L)</option>
                                <option value="P" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) === 'P')>Perempuan (P)</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="tanggal_lahir" class="form-label fw-medium">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ old('tanggal_lahir', $siswa->tanggal_lahir?->format('Y-m-d')) }}" class="form-control @error('tanggal_lahir') is-invalid @enderror" required>
                        </div>

                        <div class="col-12">
                            <label for="alamat" class="form-label fw-medium">Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea name="alamat" id="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror" required>{{ old('alamat', $siswa->alamat) }}</textarea>
                        </div>

                        <div class="col-12">
                            <label for="user_id" class="form-label fw-medium">Akun Pengguna Terhubung</label>
                            <select name="user_id" id="user_id" class="form-select">
                                <option value="">-- Tidak Dihubungkan ke Akun --</option>
                                @foreach($availableUsers as $u)
                                    <option value="{{ $u->id }}" @selected(old('user_id', $siswa->user_id) == $u->id)>{{ $u->name }} ({{ $u->email }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('siswa.index') }}" class="btn btn-outline-secondary">Batal</a>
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

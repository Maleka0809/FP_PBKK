@extends('layouts.app')

@section('title', 'Ubah Guru')
@section('page_title', 'Ubah Data Guru')
@section('page_subtitle', 'Perbarui informasi guru dan relasi akun login')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('guru.update', $guru) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nip" class="form-label fw-medium">NIP <span class="text-danger">*</span></label>
                            <input type="text" name="nip" id="nip" value="{{ old('nip', $guru->nip) }}" class="form-control @error('nip') is-invalid @enderror" required>
                        </div>

                        <div class="col-md-6">
                            <label for="nama" class="form-label fw-medium">Nama Lengkap Guru <span class="text-danger">*</span></label>
                            <input type="text" name="nama" id="nama" value="{{ old('nama', $guru->nama) }}" class="form-control @error('nama') is-invalid @enderror" required>
                        </div>

                        <div class="col-md-6">
                            <label for="jenis_kelamin" class="form-label fw-medium">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select name="jenis_kelamin" id="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                                <option value="L" @selected(old('jenis_kelamin', $guru->jenis_kelamin) === 'L')>Laki-laki (L)</option>
                                <option value="P" @selected(old('jenis_kelamin', $guru->jenis_kelamin) === 'P')>Perempuan (P)</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="telepon" class="form-label fw-medium">Nomor Telepon</label>
                            <input type="text" name="telepon" id="telepon" value="{{ old('telepon', $guru->telepon) }}" class="form-control @error('telepon') is-invalid @enderror">
                        </div>

                        <div class="col-12">
                            <label for="user_id" class="form-label fw-medium">Akun Pengguna Terhubung</label>
                            <select name="user_id" id="user_id" class="form-select">
                                <option value="">-- Tidak Dihubungkan ke Akun --</option>
                                @foreach($availableUsers as $u)
                                    <option value="{{ $u->id }}" @selected(old('user_id', $guru->user_id) == $u->id)>{{ $u->name }} ({{ $u->email }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('guru.index') }}" class="btn btn-outline-secondary">Batal</a>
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

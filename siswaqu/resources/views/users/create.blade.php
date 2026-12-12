@extends('layouts.app')

@section('title', 'Tambah Pengguna')
@section('page_title', 'Tambah Akun Pengguna')
@section('page_subtitle', 'Buat akun login baru untuk Admin, Guru, atau Siswa')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('users.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-medium">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label fw-medium">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="form-label fw-medium">Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required>
                            <div class="form-text">Minimal 6 karakter.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label fw-medium">Konfirmasi Password <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label for="role" class="form-label fw-medium">Role Pengguna <span class="text-danger">*</span></label>
                            <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
                                <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                                <option value="guru" @selected(old('role') === 'guru')>Guru</option>
                                <option value="siswa" @selected(old('role', 'siswa') === 'siswa')>Siswa</option>
                            </select>
                        </div>

                        <div class="col-md-6" id="guruSelectWrapper" style="display: none;">
                            <label for="guru_id" class="form-label fw-medium">Hubungkan ke Profil Guru (Opsional)</label>
                            <select name="guru_id" id="guru_id" class="form-select">
                                <option value="">-- Pilih Guru yang Belum Punya Akun --</option>
                                @foreach($availableGuru as $g)
                                    <option value="{{ $g->id }}" @selected(old('guru_id') == $g->id)>{{ $g->nama }} (NIP: {{ $g->nip }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6" id="siswaSelectWrapper" style="display: none;">
                            <label for="siswa_id" class="form-label fw-medium">Hubungkan ke Profil Siswa (Opsional)</label>
                            <select name="siswa_id" id="siswa_id" class="form-select">
                                <option value="">-- Pilih Siswa yang Belum Punya Akun --</option>
                                @foreach($availableSiswa as $s)
                                    <option value="{{ $s->id }}" @selected(old('siswa_id') == $s->id)>{{ $s->nama }} ({{ $s->nis }} - {{ $s->kelas?->nama_kelas }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> Simpan Pengguna
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleRoleLink() {
        const role = document.getElementById('role').value;
        document.getElementById('guruSelectWrapper').style.display = role === 'guru' ? 'block' : 'none';
        document.getElementById('siswaSelectWrapper').style.display = role === 'siswa' ? 'block' : 'none';
    }
    document.getElementById('role').addEventListener('change', toggleRoleLink);
    toggleRoleLink();
</script>
@endpush

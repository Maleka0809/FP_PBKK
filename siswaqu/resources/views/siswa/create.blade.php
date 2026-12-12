@extends('layouts.app')

@section('title', 'Tambah Siswa')
@section('page_title', 'Tambah Data Siswa')
@section('page_subtitle', 'Tambahkan siswa baru dan tempatkan ke kelas')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('siswa.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nis" class="form-label fw-medium">NIS <span class="text-danger">*</span></label>
                            <input type="text" name="nis" id="nis" value="{{ old('nis') }}" class="form-control @error('nis') is-invalid @enderror" placeholder="Contoh: 20261007" required>
                        </div>

                        <div class="col-md-6">
                            <label for="nama" class="form-label fw-medium">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                            <input type="text" name="nama" id="nama" value="{{ old('nama') }}" class="form-control @error('nama') is-invalid @enderror" placeholder="Contoh: Budi Pratama" required>
                        </div>

                        <div class="col-md-4">
                            <label for="kelas_id" class="form-label fw-medium">Penempatan Kelas <span class="text-danger">*</span></label>
                            <select name="kelas_id" id="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kelas --</option>
                                @foreach($daftarKelas as $k)
                                    <option value="{{ $k->id }}" @selected(old('kelas_id') == $k->id)>{{ $k->nama_kelas }} ({{ $k->tahun_ajaran }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="jenis_kelamin" class="form-label fw-medium">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select name="jenis_kelamin" id="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                                <option value="">-- Pilih --</option>
                                <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki (L)</option>
                                <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan (P)</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="tanggal_lahir" class="form-label fw-medium">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="form-control @error('tanggal_lahir') is-invalid @enderror" required>
                        </div>

                        <div class="col-12">
                            <label for="alamat" class="form-label fw-medium">Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea name="alamat" id="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror" placeholder="Masukkan alamat lengkap siswa" required>{{ old('alamat') }}</textarea>
                        </div>

                        <div class="col-12">
                            <hr class="my-2">
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="buat_akun" id="buat_akun" value="1" @checked(old('buat_akun'))>
                                <label class="form-check-label fw-medium" for="buat_akun">Buat akun login baru sekaligus untuk siswa ini</label>
                            </div>
                        </div>

                        <div class="col-12" id="existingUserSection">
                            <label for="user_id" class="form-label fw-medium">Atau Hubungkan ke Akun Siswa yang Sudah Ada (Opsional)</label>
                            <select name="user_id" id="user_id" class="form-select">
                                <option value="">-- Belum Dihubungkan ke Akun --</option>
                                @foreach($availableUsers as $u)
                                    <option value="{{ $u->id }}" @selected(old('user_id') == $u->id)>{{ $u->name }} ({{ $u->email }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 new-account-field" style="display: none;">
                            <label for="email" class="form-label fw-medium">Email Login Siswa <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="siswa@siswaqu.sch.id">
                        </div>

                        <div class="col-md-6 new-account-field" style="display: none;">
                            <label for="password" class="form-label fw-medium">Password Awal <span class="text-danger">*</span></label>
                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 6 karakter">
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('siswa.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> Simpan Siswa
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
    const buatAkun = document.getElementById('buat_akun');
    function syncAccountFields() {
        const checked = buatAkun.checked;
        document.getElementById('existingUserSection').style.display = checked ? 'none' : 'block';
        document.querySelectorAll('.new-account-field').forEach(el => el.style.display = checked ? 'block' : 'none');
    }
    buatAkun.addEventListener('change', syncAccountFields);
    syncAccountFields();
</script>
@endpush

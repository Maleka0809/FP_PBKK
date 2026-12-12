<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'nis' => ['required', 'string', 'max:30', 'unique:siswa,nis'],
            'nama' => ['required', 'string', 'max:100'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tanggal_lahir' => ['required', 'date'],
            'alamat' => ['required', 'string', 'max:500'],
            'user_id' => ['nullable', 'exists:users,id', 'unique:siswa,user_id'],
            'buat_akun' => ['nullable', 'boolean'],
            'email' => ['nullable', 'required_if:buat_akun,1', 'email', 'max:150', 'unique:users,email'],
            'password' => ['nullable', 'required_if:buat_akun,1', 'string', 'min:6'],
        ];
    }

    public function messages(): array
    {
        return [
            'nis.required' => 'NIS siswa wajib diisi.',
            'nis.unique' => 'NIS sudah terdaftar. Gunakan NIS yang unik.',
            'nama.required' => 'Nama siswa wajib diisi.',
            'kelas_id.required' => 'Kelas siswa wajib dipilih.',
            'kelas_id.exists' => 'Kelas yang dipilih tidak ditemukan.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus L (Laki-laki) atau P (Perempuan).',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
            'alamat.required' => 'Alamat siswa wajib diisi.',
            'user_id.unique' => 'Akun pengguna tersebut sudah terhubung dengan siswa lain.',
            'email.required_if' => 'Email wajib diisi jika membuat akun login baru.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'password.required_if' => 'Password wajib diisi jika membuat akun login baru.',
            'password.min' => 'Password minimal 6 karakter.',
        ];
    }
}

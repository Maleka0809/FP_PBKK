<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGuruRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'nip' => ['required', 'string', 'max:30', 'unique:guru,nip'],
            'nama' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'telepon' => ['nullable', 'string', 'max:25'],
            'user_id' => ['nullable', 'exists:users,id', 'unique:guru,user_id'],
            'buat_akun' => ['nullable', 'boolean'],
            'email' => ['nullable', 'required_if:buat_akun,1', 'email', 'max:150', 'unique:users,email'],
            'password' => ['nullable', 'required_if:buat_akun,1', 'string', 'min:6'],
        ];
    }

    public function messages(): array
    {
        return [
            'nip.required' => 'NIP guru wajib diisi.',
            'nip.unique' => 'NIP sudah terdaftar. Gunakan NIP yang unik.',
            'nama.required' => 'Nama guru wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus L (Laki-laki) atau P (Perempuan).',
            'user_id.unique' => 'Akun pengguna tersebut sudah terhubung dengan guru lain.',
            'email.required_if' => 'Email wajib diisi jika membuat akun login baru.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'password.required_if' => 'Password wajib diisi jika membuat akun login baru.',
            'password.min' => 'Password minimal 6 karakter.',
        ];
    }
}

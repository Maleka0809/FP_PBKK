<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateGuruRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $guruId = $this->route('guru')?->id ?? $this->route('guru');

        return [
            'nip' => [
                'required',
                'string',
                'max:30',
                Rule::unique('guru', 'nip')->ignore($guruId),
            ],
            'nama' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'telepon' => ['nullable', 'string', 'max:25'],
            'user_id' => [
                'nullable',
                'exists:users,id',
                Rule::unique('guru', 'user_id')->ignore($guruId),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nip.required' => 'NIP guru wajib diisi.',
            'nip.unique' => 'NIP sudah terdaftar pada guru lain.',
            'nama.required' => 'Nama guru wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus L (Laki-laki) atau P (Perempuan).',
            'user_id.unique' => 'Akun pengguna tersebut sudah terhubung dengan guru lain.',
        ];
    }
}

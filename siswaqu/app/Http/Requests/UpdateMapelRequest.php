<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMapelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $mapelId = $this->route('mapel')?->id ?? $this->route('mapel');

        return [
            'kode_mapel' => [
                'required',
                'string',
                'max:20',
                Rule::unique('mapel', 'kode_mapel')->ignore($mapelId),
            ],
            'nama_mapel' => ['required', 'string', 'max:100'],
            'guru_id' => ['required', 'exists:guru,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_mapel.required' => 'Kode mata pelajaran wajib diisi.',
            'kode_mapel.unique' => 'Kode mata pelajaran sudah digunakan mata pelajaran lain.',
            'nama_mapel.required' => 'Nama mata pelajaran wajib diisi.',
            'guru_id.required' => 'Guru pengampu wajib dipilih.',
            'guru_id.exists' => 'Guru pengampu yang dipilih tidak valid.',
        ];
    }
}

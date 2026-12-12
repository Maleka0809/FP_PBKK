<?php

namespace App\Http\Requests;

use App\Models\Mapel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreNilaiRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isGuru()) {
            if ($this->filled('mapel_id')) {
                $mapel = Mapel::find($this->input('mapel_id'));
                if ($mapel && (! $user->guru || $mapel->guru_id !== $user->guru->id)) {
                    return false;
                }
            }

            return true;
        }

        return false;
    }

    public function rules(): array
    {
        return [
            'siswa_id' => ['required', 'exists:siswa,id'],
            'mapel_id' => [
                'required',
                'exists:mapel,id',
                Rule::unique('nilai', 'mapel_id')->where(function ($query) {
                    return $query->where('siswa_id', $this->input('siswa_id'));
                }),
            ],
            'nilai' => ['required', 'numeric', 'min:0', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'siswa_id.required' => 'Siswa wajib dipilih.',
            'siswa_id.exists' => 'Data siswa tidak ditemukan.',
            'mapel_id.required' => 'Mata pelajaran wajib dipilih.',
            'mapel_id.exists' => 'Data mata pelajaran tidak ditemukan.',
            'mapel_id.unique' => 'Nilai untuk siswa dan mata pelajaran tersebut sudah ada. Silakan ubah nilai yang sudah tercatat.',
            'nilai.required' => 'Nilai wajib diisi.',
            'nilai.numeric' => 'Nilai harus berupa angka.',
            'nilai.min' => 'Nilai minimal adalah 0.',
            'nilai.max' => 'Nilai maksimal adalah 100.',
        ];
    }
}

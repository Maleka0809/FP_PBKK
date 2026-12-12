<?php

namespace App\Http\Requests;

use App\Models\Mapel;
use App\Models\Nilai;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateNilaiRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        /** @var Nilai|null $nilai */
        $nilai = $this->route('nilai');

        if (! $user || ! $nilai) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isGuru()) {
            $guruId = $user->guru?->id;
            if (! $guruId || $nilai->mapel?->guru_id !== $guruId) {
                return false;
            }

            if ($this->filled('mapel_id')) {
                $targetMapel = Mapel::find($this->input('mapel_id'));
                if ($targetMapel && $targetMapel->guru_id !== $guruId) {
                    return false;
                }
            }

            return true;
        }

        return false;
    }

    public function rules(): array
    {
        /** @var Nilai $nilai */
        $nilai = $this->route('nilai');
        $siswaId = $this->input('siswa_id', $nilai->siswa_id);

        return [
            'siswa_id' => ['sometimes', 'required', 'exists:siswa,id'],
            'mapel_id' => [
                'sometimes',
                'required',
                'exists:mapel,id',
                Rule::unique('nilai', 'mapel_id')
                    ->where(fn ($query) => $query->where('siswa_id', $siswaId))
                    ->ignore($nilai->id),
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
            'mapel_id.unique' => 'Nilai untuk siswa dan mata pelajaran tersebut sudah ada.',
            'nilai.required' => 'Nilai wajib diisi.',
            'nilai.numeric' => 'Nilai harus berupa angka.',
            'nilai.min' => 'Nilai minimal adalah 0.',
            'nilai.max' => 'Nilai maksimal adalah 100.',
        ];
    }
}

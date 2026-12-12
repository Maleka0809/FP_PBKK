<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'siswa' => Siswa::count(),
            'guru' => Guru::count(),
            'kelas' => Kelas::count(),
            'mapel' => Mapel::count(),
            'users' => User::count(),
            'nilai' => Nilai::count(),
        ];

        if ($user->isAdmin()) {
            $ringkasanKelas = Kelas::withCount('siswa')
                ->orderBy('nama_kelas')
                ->get();

            $nilaiTerbaru = Nilai::with(['siswa.kelas', 'mapel.guru'])
                ->latest('updated_at')
                ->take(6)
                ->get();

            return view('dashboard.index', compact('stats', 'ringkasanKelas', 'nilaiTerbaru'));
        }

        if ($user->isGuru()) {
            $guru = $user->guru;
            $mapelDiampu = collect();
            $nilaiTerbaruGuru = collect();
            $totalNilaiGuru = 0;

            if ($guru) {
                $mapelDiampu = Mapel::withCount('nilai')
                    ->where('guru_id', $guru->id)
                    ->orderBy('kode_mapel')
                    ->get();

                $totalNilaiGuru = Nilai::whereHas('mapel', fn ($q) => $q->where('guru_id', $guru->id))->count();

                $nilaiTerbaruGuru = Nilai::with(['siswa.kelas', 'mapel'])
                    ->whereHas('mapel', fn ($q) => $q->where('guru_id', $guru->id))
                    ->latest('updated_at')
                    ->take(6)
                    ->get();
            }

            return view('dashboard.index', compact('stats', 'guru', 'mapelDiampu', 'nilaiTerbaruGuru', 'totalNilaiGuru'));
        }

        // Role: Siswa
        $siswa = $user->siswa?->load(['kelas', 'nilai.mapel.guru']);
        $nilaiSiswa = $siswa ? $siswa->nilai : collect();

        return view('dashboard.index', compact('stats', 'siswa', 'nilaiSiswa'));
    }
}

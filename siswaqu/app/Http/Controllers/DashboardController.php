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

            $chartKelas = [
                'labels' => $ringkasanKelas->pluck('nama_kelas')->values(),
                'data' => $ringkasanKelas->pluck('siswa_count')->values(),
            ];
            $chartPredikat = $this->getPredikatSummary();

            return view('dashboard.index', compact(
                'stats',
                'ringkasanKelas',
                'nilaiTerbaru',
                'chartKelas',
                'chartPredikat'
            ));
        }

        if ($user->isGuru()) {
            $guru = $user->guru;
            $mapelDiampu = collect();
            $nilaiTerbaruGuru = collect();
            $totalNilaiGuru = 0;

            if ($guru) {
                $mapelDiampu = Mapel::withCount('nilai')
                    ->withAvg('nilai', 'nilai')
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

            $chartMapel = [
                'labels' => $mapelDiampu->pluck('nama_mapel')->values(),
                'data' => $mapelDiampu->map(fn ($m) => round((float) ($m->nilai_avg_nilai ?? 0), 2))->values(),
            ];
            $chartPredikat = $guru
                ? $this->getPredikatSummary($guru->id)
                : $this->emptyPredikatSummary();

            return view('dashboard.index', compact(
                'stats',
                'guru',
                'mapelDiampu',
                'nilaiTerbaruGuru',
                'totalNilaiGuru',
                'chartMapel',
                'chartPredikat'
            ));
        }

        // Role: Siswa
        $siswa = $user->siswa?->load(['kelas', 'nilai.mapel.guru']);
        $nilaiSiswa = $siswa ? $siswa->nilai : collect();

        return view('dashboard.index', compact('stats', 'siswa', 'nilaiSiswa'));
    }

    /**
     * Hitung distribusi predikat nilai (opsional difilter berdasarkan guru pengampu).
     */
    private function getPredikatSummary(?int $guruId = null): array
    {
        $row = Nilai::query()
            ->when($guruId !== null, fn ($q) => $q->whereHas('mapel', fn ($mq) => $mq->where('guru_id', $guruId)))
            ->selectRaw('
                SUM(CASE WHEN nilai >= 85 THEN 1 ELSE 0 END) as A,
                SUM(CASE WHEN nilai >= 75 AND nilai < 85 THEN 1 ELSE 0 END) as B,
                SUM(CASE WHEN nilai >= 65 AND nilai < 75 THEN 1 ELSE 0 END) as C,
                SUM(CASE WHEN nilai >= 55 AND nilai < 65 THEN 1 ELSE 0 END) as D,
                SUM(CASE WHEN nilai < 55 THEN 1 ELSE 0 END) as E
            ')
            ->first();

        return [
            'labels' => ['A (≥85)', 'B (75–84)', 'C (65–74)', 'D (55–64)', 'E (<55)'],
            'data' => [
                (int) ($row->A ?? 0),
                (int) ($row->B ?? 0),
                (int) ($row->C ?? 0),
                (int) ($row->D ?? 0),
                (int) ($row->E ?? 0),
            ],
        ];
    }

    private function emptyPredikatSummary(): array
    {
        return [
            'labels' => ['A (≥85)', 'B (75–84)', 'C (65–74)', 'D (55–64)', 'E (<55)'],
            'data' => [0, 0, 0, 0, 0],
        ];
    }
}

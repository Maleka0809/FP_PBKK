<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $daftarKelas = collect();
        $daftarMapel = collect();
        $daftarSiswa = collect();

        if ($user->isAdmin()) {
            $daftarKelas = Kelas::withCount('siswa')->orderBy('nama_kelas')->get();
            $daftarMapel = Mapel::with('guru')->orderBy('nama_mapel')->get();
            $daftarSiswa = Siswa::with('kelas')->orderBy('nama')->get();
        } elseif ($user->isGuru()) {
            $guruId = $user->guru?->id ?? 0;
            $daftarMapel = Mapel::where('guru_id', $guruId)->orderBy('nama_mapel')->get();
        }

        return view('laporan.index', compact('daftarKelas', 'daftarMapel', 'daftarSiswa'));
    }

    /**
     * FR-030: Daftar siswa per kelas (PDF)
     */
    public function siswaPerKelas(Request $request): Response
    {
        $kelasId = $request->query('kelas_id');

        $daftarKelas = Kelas::with(['siswa' => fn ($q) => $q->orderBy('nama')])
            ->when($kelasId, fn ($q) => $q->where('id', $kelasId))
            ->orderBy('nama_kelas')
            ->get();

        $pdf = Pdf::loadView('laporan.pdf.siswa-kelas', [
            'daftarKelas' => $daftarKelas,
            'tanggalCetak' => now()->format('d F Y, H:i'),
        ])->setPaper('a4', 'portrait');

        $filename = $kelasId && $daftarKelas->first()
            ? 'laporan-siswa-kelas-' . str($daftarKelas->first()->nama_kelas)->slug() . '.pdf'
            : 'laporan-daftar-siswa-per-kelas.pdf';

        return $pdf->download($filename);
    }

    /**
     * FR-031: Daftar guru dan mata pelajaran yang diampu (PDF)
     */
    public function guruDanMapel(): Response
    {
        $daftarGuru = Guru::with(['mapel' => fn ($q) => $q->orderBy('kode_mapel')])
            ->orderBy('nama')
            ->get();

        $pdf = Pdf::loadView('laporan.pdf.guru-mapel', [
            'daftarGuru' => $daftarGuru,
            'tanggalCetak' => now()->format('d F Y, H:i'),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-daftar-guru-dan-mapel.pdf');
    }

    /**
     * FR-032: Rekap nilai per mata pelajaran (PDF)
     */
    public function nilaiPerMapel(Request $request): Response
    {
        $user = $request->user();
        $mapelId = $request->query('mapel_id');

        if ($user->isGuru()) {
            $guruId = $user->guru?->id ?? 0;

            if ($mapelId) {
                $checkMapel = Mapel::findOrFail($mapelId);
                if ($checkMapel->guru_id !== $guruId) {
                    abort(403, 'Akses ditolak. Anda hanya dapat mencetak laporan mata pelajaran yang Anda ampu.');
                }
            }

            $daftarMapel = Mapel::with(['guru', 'nilai.siswa.kelas'])
                ->where('guru_id', $guruId)
                ->when($mapelId, fn ($q) => $q->where('id', $mapelId))
                ->orderBy('kode_mapel')
                ->get();
        } else {
            $daftarMapel = Mapel::with(['guru', 'nilai.siswa.kelas'])
                ->when($mapelId, fn ($q) => $q->where('id', $mapelId))
                ->orderBy('kode_mapel')
                ->get();
        }

        $pdf = Pdf::loadView('laporan.pdf.nilai-mapel', [
            'daftarMapel' => $daftarMapel,
            'tanggalCetak' => now()->format('d F Y, H:i'),
        ])->setPaper('a4', 'portrait');

        $filename = $mapelId && $daftarMapel->first()
            ? 'laporan-nilai-mapel-' . str($daftarMapel->first()->kode_mapel)->slug() . '.pdf'
            : 'laporan-rekap-nilai-per-mapel.pdf';

        return $pdf->download($filename);
    }

    /**
     * FR-033: Rekap nilai per siswa (PDF)
     */
    public function nilaiPerSiswa(Request $request): Response
    {
        $user = $request->user();

        if ($user->isSiswa()) {
            $ownSiswa = $user->siswa;
            if (! $ownSiswa) {
                abort(403, 'Profil siswa belum terhubung ke akun Anda.');
            }

            if ($request->filled('siswa_id') && (int) $request->query('siswa_id') !== $ownSiswa->id) {
                abort(403, 'Akses ditolak. Anda hanya dapat mencetak rekap nilai milik sendiri.');
            }

            $siswa = $ownSiswa->load(['kelas', 'nilai.mapel.guru']);
        } else {
            $request->validate([
                'siswa_id' => ['required', 'exists:siswa,id'],
            ], [
                'siswa_id.required' => 'Silakan pilih siswa terlebih dahulu.',
                'siswa_id.exists' => 'Data siswa tidak ditemukan.',
            ]);

            $siswa = Siswa::with(['kelas', 'nilai.mapel.guru'])->findOrFail($request->query('siswa_id'));
        }

        $pdf = Pdf::loadView('laporan.pdf.nilai-siswa', [
            'siswa' => $siswa,
            'tanggalCetak' => now()->format('d F Y, H:i'),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-nilai-siswa-' . $siswa->nis . '.pdf');
    }
}

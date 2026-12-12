<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNilaiRequest;
use App\Http\Requests\UpdateNilaiRequest;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NilaiController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $search = trim((string) $request->query('search', ''));

        if ($user->isSiswa()) {
            $siswa = $user->siswa?->load('kelas');
            $nilaiList = collect();

            if ($siswa) {
                $nilaiList = Nilai::with(['mapel.guru'])
                    ->where('siswa_id', $siswa->id)
                    ->when($search !== '', function ($query) use ($search) {
                        $query->whereHas('mapel', function ($q) use ($search) {
                            $q->where('nama_mapel', 'like', "%{$search}%")
                                ->orWhere('kode_mapel', 'like', "%{$search}%");
                        });
                    })
                    ->orderBy('mapel_id')
                    ->get();
            }

            return view('nilai.siswa', compact('siswa', 'nilaiList', 'search'));
        }

        $mapelId = (string) $request->query('mapel_id', '');
        $kelasId = (string) $request->query('kelas_id', '');

        if ($user->isGuru()) {
            $guruId = $user->guru?->id ?? 0;

            if ($mapelId !== '') {
                $requestedMapel = Mapel::find($mapelId);
                if ($requestedMapel && $requestedMapel->guru_id !== $guruId) {
                    abort(403, 'Akses ditolak. Anda tidak mengampu mata pelajaran ini.');
                }
            }

            $daftarMapel = Mapel::where('guru_id', $guruId)->orderBy('nama_mapel')->get();
        } else {
            $daftarMapel = Mapel::with('guru')->orderBy('nama_mapel')->get();
        }

        $daftarKelas = Kelas::orderBy('nama_kelas')->get();

        $nilaiList = Nilai::with(['siswa.kelas', 'mapel.guru'])
            ->when($user->isGuru(), function ($query) use ($user) {
                $guruId = $user->guru?->id ?? 0;
                $query->whereHas('mapel', fn ($q) => $q->where('guru_id', $guruId));
            })
            ->when($mapelId !== '', function ($query) use ($mapelId) {
                $query->where('mapel_id', $mapelId);
            })
            ->when($kelasId !== '', function ($query) use ($kelasId) {
                $query->whereHas('siswa', fn ($q) => $q->where('kelas_id', $kelasId));
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('siswa', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%");
                });
            })
            ->latest('updated_at')
            ->paginate(12)
            ->withQueryString();

        return view('nilai.index', compact('nilaiList', 'daftarMapel', 'daftarKelas', 'mapelId', 'kelasId', 'search'));
    }

    public function create(Request $request): View
    {
        $user = $request->user();
        $selectedMapelId = (string) $request->query('mapel_id', '');
        $selectedSiswaId = (string) $request->query('siswa_id', '');

        if ($user->isGuru()) {
            $guruId = $user->guru?->id ?? 0;

            if ($selectedMapelId !== '') {
                $requestedMapel = Mapel::find($selectedMapelId);
                if ($requestedMapel && $requestedMapel->guru_id !== $guruId) {
                    abort(403, 'Akses ditolak. Anda tidak mengampu mata pelajaran ini.');
                }
            }

            $daftarMapel = Mapel::where('guru_id', $guruId)->orderBy('nama_mapel')->get();
        } else {
            $daftarMapel = Mapel::with('guru')->orderBy('nama_mapel')->get();
        }

        $daftarSiswa = Siswa::with('kelas')
            ->orderBy('kelas_id')
            ->orderBy('nama')
            ->get();

        return view('nilai.create', compact('daftarMapel', 'daftarSiswa', 'selectedMapelId', 'selectedSiswaId'));
    }

    public function store(StoreNilaiRequest $request): RedirectResponse
    {
        Nilai::create($request->validated());

        return redirect()
            ->route('nilai.index', ['mapel_id' => $request->input('mapel_id')])
            ->with('success', 'Nilai siswa berhasil disimpan.');
    }

    public function show(Request $request, Nilai $nilai): RedirectResponse
    {
        $user = $request->user();

        if ($user->isSiswa()) {
            if (! $user->siswa || $nilai->siswa_id !== $user->siswa->id) {
                abort(403, 'Akses ditolak. Anda hanya dapat melihat nilai milik sendiri.');
            }

            return redirect()->route('nilai.index');
        }

        if ($user->isGuru()) {
            $guruId = $user->guru?->id ?? 0;
            if ($nilai->mapel?->guru_id !== $guruId) {
                abort(403, 'Akses ditolak. Anda tidak mengampu mata pelajaran ini.');
            }
        }

        return redirect()->route('nilai.edit', $nilai);
    }

    public function edit(Request $request, Nilai $nilai): View
    {
        $user = $request->user();
        $nilai->load(['siswa.kelas', 'mapel.guru']);

        if ($user->isGuru()) {
            $guruId = $user->guru?->id ?? 0;
            if ($nilai->mapel?->guru_id !== $guruId) {
                abort(403, 'Akses ditolak. Anda hanya dapat mengubah nilai pada mata pelajaran yang Anda ampu.');
            }

            $daftarMapel = Mapel::where('guru_id', $guruId)->orderBy('nama_mapel')->get();
        } else {
            $daftarMapel = Mapel::with('guru')->orderBy('nama_mapel')->get();
        }

        $daftarSiswa = Siswa::with('kelas')
            ->orderBy('kelas_id')
            ->orderBy('nama')
            ->get();

        return view('nilai.edit', compact('nilai', 'daftarMapel', 'daftarSiswa'));
    }

    public function update(UpdateNilaiRequest $request, Nilai $nilai): RedirectResponse
    {
        $nilai->update($request->validated());

        return redirect()
            ->route('nilai.index', ['mapel_id' => $nilai->mapel_id])
            ->with('success', 'Nilai siswa berhasil diperbarui.');
    }

    public function destroy(Request $request, Nilai $nilai): RedirectResponse
    {
        $user = $request->user();

        if ($user->isGuru()) {
            $guruId = $user->guru?->id ?? 0;
            if ($nilai->mapel?->guru_id !== $guruId) {
                abort(403, 'Akses ditolak. Anda hanya dapat menghapus nilai pada mata pelajaran yang Anda ampu.');
            }
        }

        $mapelId = $nilai->mapel_id;
        $nilai->delete();

        return redirect()
            ->route('nilai.index', ['mapel_id' => $mapelId])
            ->with('success', 'Data nilai berhasil dihapus.');
    }
}

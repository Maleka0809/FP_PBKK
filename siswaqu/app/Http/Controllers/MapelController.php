<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMapelRequest;
use App\Http\Requests\UpdateMapelRequest;
use App\Models\Guru;
use App\Models\Mapel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MapelController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $search = trim((string) $request->query('search', ''));
        $guruId = $request->query('guru_id', '');

        $daftarGuru = Guru::orderBy('nama')->get();

        $mapelList = Mapel::with('guru')
            ->withCount('nilai')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_mapel', 'like', "%{$search}%")
                        ->orWhere('kode_mapel', 'like', "%{$search}%");
                });
            })
            ->when($guruId !== '', function ($query) use ($guruId) {
                $query->where('guru_id', $guruId);
            })
            ->orderBy('kode_mapel')
            ->paginate(10)
            ->withQueryString();

        $myMapel = null;
        if ($user->isGuru() && $user->guru) {
            $myMapel = Mapel::withCount('nilai')
                ->where('guru_id', $user->guru->id)
                ->orderBy('kode_mapel')
                ->get();
        }

        return view('mapel.index', compact('mapelList', 'daftarGuru', 'search', 'guruId', 'myMapel'));
    }

    public function create(): View
    {
        $daftarGuru = Guru::orderBy('nama')->get();

        return view('mapel.create', compact('daftarGuru'));
    }

    public function store(StoreMapelRequest $request): RedirectResponse
    {
        Mapel::create($request->validated());

        return redirect()
            ->route('mapel.index')
            ->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function show(Request $request, Mapel $mapel): View
    {
        $user = $request->user();

        if ($user->isGuru() && (! $user->guru || $mapel->guru_id !== $user->guru->id)) {
            abort(403, 'Akses ditolak. Anda tidak mengampu mata pelajaran ini.');
        }

        $mapel->load(['guru', 'nilai.siswa.kelas']);

        return view('mapel.show', compact('mapel'));
    }

    public function edit(Mapel $mapel): View
    {
        $daftarGuru = Guru::orderBy('nama')->get();

        return view('mapel.edit', compact('mapel', 'daftarGuru'));
    }

    public function update(UpdateMapelRequest $request, Mapel $mapel): RedirectResponse
    {
        $mapel->update($request->validated());

        return redirect()
            ->route('mapel.index')
            ->with('success', 'Data mata pelajaran berhasil diperbarui.');
    }

    public function destroy(Mapel $mapel): RedirectResponse
    {
        $mapel->delete();

        return redirect()
            ->route('mapel.index')
            ->with('success', 'Mata pelajaran beserta data nilai terkait berhasil dihapus.');
    }
}

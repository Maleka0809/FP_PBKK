<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSiswaRequest;
use App\Http\Requests\UpdateSiswaRequest;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isSiswa()) {
            $siswa = $user->siswa?->load(['kelas', 'user', 'nilai.mapel.guru']);

            return view('siswa.profile', compact('siswa'));
        }

        $search = trim((string) $request->query('search', ''));
        $kelasId = $request->query('kelas_id', '');

        $daftarKelas = Kelas::orderBy('nama_kelas')->get();

        $siswaList = Siswa::with(['kelas', 'user'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%")
                        ->orWhere('alamat', 'like', "%{$search}%");
                });
            })
            ->when($kelasId !== '', function ($query) use ($kelasId) {
                $query->where('kelas_id', $kelasId);
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('siswa.index', compact('siswaList', 'daftarKelas', 'search', 'kelasId'));
    }

    public function create(): View
    {
        $daftarKelas = Kelas::orderBy('nama_kelas')->get();
        $availableUsers = User::where('role', 'siswa')
            ->whereDoesntHave('siswa')
            ->orderBy('name')
            ->get();

        return view('siswa.create', compact('daftarKelas', 'availableUsers'));
    }

    public function store(StoreSiswaRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $request) {
            $userId = $validated['user_id'] ?? null;

            if ($request->boolean('buat_akun') && ! empty($validated['email']) && ! empty($validated['password'])) {
                $newUser = User::create([
                    'name' => $validated['nama'],
                    'email' => $validated['email'],
                    'password' => $validated['password'],
                    'role' => 'siswa',
                ]);
                $userId = $newUser->id;
            }

            Siswa::create([
                'user_id' => $userId,
                'kelas_id' => $validated['kelas_id'],
                'nis' => $validated['nis'],
                'nama' => $validated['nama'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'alamat' => $validated['alamat'],
            ]);
        });

        return redirect()
            ->route('siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(Request $request, Siswa $siswa): View
    {
        $user = $request->user();

        if ($user->isSiswa() && (! $user->siswa || $user->siswa->id !== $siswa->id)) {
            abort(403, 'Akses ditolak. Anda hanya dapat melihat data diri sendiri.');
        }

        $siswa->load(['kelas', 'user']);

        $nilaiQuery = $siswa->nilai()->with('mapel.guru');
        if ($user->isGuru()) {
            $guruId = $user->guru?->id ?? 0;
            $nilaiQuery->whereHas('mapel', fn ($q) => $q->where('guru_id', $guruId));
        }
        $daftarNilai = $nilaiQuery->get();

        return view('siswa.show', compact('siswa', 'daftarNilai'));
    }

    public function edit(Siswa $siswa): View
    {
        $daftarKelas = Kelas::orderBy('nama_kelas')->get();
        $availableUsers = User::where('role', 'siswa')
            ->where(function ($q) use ($siswa) {
                $q->whereDoesntHave('siswa')
                    ->orWhere('id', $siswa->user_id);
            })
            ->orderBy('name')
            ->get();

        return view('siswa.edit', compact('siswa', 'daftarKelas', 'availableUsers'));
    }

    public function update(UpdateSiswaRequest $request, Siswa $siswa): RedirectResponse
    {
        $validated = $request->validated();

        $siswa->update([
            'user_id' => $validated['user_id'] ?? null,
            'kelas_id' => $validated['kelas_id'],
            'nis' => $validated['nis'],
            'nama' => $validated['nama'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'alamat' => $validated['alamat'],
        ]);

        return redirect()
            ->route('siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa): RedirectResponse
    {
        $siswa->delete();

        return redirect()
            ->route('siswa.index')
            ->with('success', 'Data siswa beserta data nilai terkait berhasil dihapus.');
    }
}

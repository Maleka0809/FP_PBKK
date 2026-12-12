<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGuruRequest;
use App\Http\Requests\UpdateGuruRequest;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class GuruController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isGuru()) {
            $guru = $user->guru?->load(['mapel' => fn ($q) => $q->withCount('nilai')->orderBy('nama_mapel')]);

            return view('guru.profile', compact('guru'));
        }

        $search = trim((string) $request->query('search', ''));

        $guruList = Guru::with(['user'])
            ->withCount('mapel')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                        ->orWhere('nip', 'like', "%{$search}%")
                        ->orWhere('telepon', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('guru.index', compact('guruList', 'search'));
    }

    public function create(): View
    {
        $availableUsers = User::where('role', 'guru')
            ->whereDoesntHave('guru')
            ->orderBy('name')
            ->get();

        return view('guru.create', compact('availableUsers'));
    }

    public function store(StoreGuruRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $request) {
            $userId = $validated['user_id'] ?? null;

            if ($request->boolean('buat_akun') && ! empty($validated['email']) && ! empty($validated['password'])) {
                $newUser = User::create([
                    'name' => $validated['nama'],
                    'email' => $validated['email'],
                    'password' => $validated['password'],
                    'role' => 'guru',
                ]);
                $userId = $newUser->id;
            }

            Guru::create([
                'user_id' => $userId,
                'nip' => $validated['nip'],
                'nama' => $validated['nama'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'telepon' => $validated['telepon'] ?? null,
            ]);
        });

        return redirect()
            ->route('guru.index')
            ->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function show(Request $request, Guru $guru): View
    {
        $user = $request->user();

        if ($user->isGuru() && (! $user->guru || $user->guru->id !== $guru->id)) {
            abort(403, 'Akses ditolak. Anda hanya dapat melihat data diri sendiri.');
        }

        $guru->load(['user', 'mapel' => fn ($q) => $q->withCount('nilai')->orderBy('nama_mapel')]);

        return view('guru.show', compact('guru'));
    }

    public function edit(Guru $guru): View
    {
        $availableUsers = User::where('role', 'guru')
            ->where(function ($q) use ($guru) {
                $q->whereDoesntHave('guru')
                    ->orWhere('id', $guru->user_id);
            })
            ->orderBy('name')
            ->get();

        return view('guru.edit', compact('guru', 'availableUsers'));
    }

    public function update(UpdateGuruRequest $request, Guru $guru): RedirectResponse
    {
        $validated = $request->validated();

        $guru->update([
            'user_id' => $validated['user_id'] ?? null,
            'nip' => $validated['nip'],
            'nama' => $validated['nama'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'telepon' => $validated['telepon'] ?? null,
        ]);

        return redirect()
            ->route('guru.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Guru $guru): RedirectResponse
    {
        if ($guru->mapel()->exists()) {
            return back()->with('error', 'Guru tidak dapat dihapus karena masih mengampu mata pelajaran. Ganti guru pengampu terlebih dahulu.');
        }

        $guru->delete();

        return redirect()
            ->route('guru.index')
            ->with('success', 'Data guru berhasil dihapus.');
    }
}

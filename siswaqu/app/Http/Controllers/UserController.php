<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $role = trim((string) $request->query('role', ''));

        $users = User::with(['guru', 'siswa.kelas'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(in_array($role, ['admin', 'guru', 'siswa'], true), function ($query) use ($role) {
                $query->where('role', $role);
            })
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users', 'search', 'role'));
    }

    public function create(): View
    {
        $availableGuru = Guru::whereNull('user_id')->orderBy('nama')->get();
        $availableSiswa = Siswa::with('kelas')->whereNull('user_id')->orderBy('nama')->get();

        return view('users.create', compact('availableGuru', 'availableSiswa'));
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => $validated['role'],
            ]);

            if ($validated['role'] === 'guru' && ! empty($validated['guru_id'])) {
                Guru::whereNull('user_id')
                    ->where('id', $validated['guru_id'])
                    ->update(['user_id' => $user->id]);
            }

            if ($validated['role'] === 'siswa' && ! empty($validated['siswa_id'])) {
                Siswa::whereNull('user_id')
                    ->where('id', $validated['siswa_id'])
                    ->update(['user_id' => $user->id]);
            }
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        $user->load(['guru', 'siswa']);

        $availableGuru = Guru::whereNull('user_id')
            ->orWhere('user_id', $user->id)
            ->orderBy('nama')
            ->get();

        $availableSiswa = Siswa::with('kelas')
            ->whereNull('user_id')
            ->orWhere('user_id', $user->id)
            ->orderBy('nama')
            ->get();

        return view('users.edit', compact('user', 'availableGuru', 'availableSiswa'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $user) {
            $payload = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => $validated['role'],
            ];

            if (! empty($validated['password'])) {
                $payload['password'] = $validated['password'];
            }

            $user->update($payload);

            // Reset relasi lama terlebih dahulu
            Guru::where('user_id', $user->id)->update(['user_id' => null]);
            Siswa::where('user_id', $user->id)->update(['user_id' => null]);

            if ($validated['role'] === 'guru' && ! empty($validated['guru_id'])) {
                Guru::where(function ($q) use ($user) {
                    $q->whereNull('user_id')->orWhere('user_id', $user->id);
                })
                    ->where('id', $validated['guru_id'])
                    ->update(['user_id' => $user->id]);
            }

            if ($validated['role'] === 'siswa' && ! empty($validated['siswa_id'])) {
                Siswa::where(function ($q) use ($user) {
                    $q->whereNull('user_id')->orWhere('user_id', $user->id);
                })
                    ->where('id', $validated['siswa_id'])
                    ->update(['user_id' => $user->id]);
            }
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'Data akun pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Kelola akun login. Hanya untuk superadmin (route middleware role:superadmin).
 */
class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $role = (string) $request->query('role', 'all');

        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $like = '%'.mb_strtolower($search).'%';
                $query->where(function ($q) use ($like) {
                    $q->whereRaw('LOWER(name) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(email) LIKE ?', [$like]);
                });
            })
            ->when(in_array($role, User::ROLES, true), fn ($query) => $query->where('role', $role))
            ->orderByRaw("CASE role WHEN 'superadmin' THEN 0 WHEN 'owner' THEN 1 ELSE 2 END")
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('users.index', [
            'users' => $users,
            'filters' => ['search' => $search, 'role' => $role],
            'summary' => User::query()
                ->selectRaw('role, COUNT(*) as total')
                ->groupBy('role')
                ->pluck('total', 'role'),
        ]);
    }

    public function create(): View
    {
        return view('users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)],
            'role' => ['required', Rule::in(User::ROLES)],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create($validated);
        $user->forceFill(['email_verified_at' => now()])->save();

        return redirect()
            ->route('users.index')
            ->with('success', "Akun {$user->email} berhasil dibuat.");
    }

    public function edit(User $user): View
    {
        return view('users.edit', ['user' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
            'role' => ['required', Rule::in(User::ROLES)],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        $isSelf = $request->user()->is($user);

        if ($validated['role'] !== $user->role) {
            if ($isSelf) {
                return back()->withInput()->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
            }

            if ($user->isSuperadmin() && $this->isLastSuperadmin($user)) {
                return back()->withInput()->with('error', 'Harus ada minimal satu superadmin.');
            }
        }

        if (blank($validated['password'] ?? null)) {
            unset($validated['password']);
        }

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = now();
        }

        $user->save();

        return redirect()
            ->route('users.index')
            ->with('success', "Akun {$user->email} berhasil diperbarui.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->isSuperadmin() && $this->isLastSuperadmin($user)) {
            return back()->with('error', 'Harus ada minimal satu superadmin.');
        }

        $email = $user->email;
        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', "Akun {$email} berhasil dihapus.");
    }

    private function isLastSuperadmin(User $user): bool
    {
        return User::where('role', User::ROLE_SUPERADMIN)
            ->whereKeyNot($user->getKey())
            ->doesntExist();
    }
}

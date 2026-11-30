<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $role = (string) $request->query('role', '');
        $search = trim((string) $request->query('q', ''));
        $hasUsername = Schema::hasColumn('users', 'username');

        $totalUsers = User::count();
        $adminCount = User::where('role', 'admin')->count();
        $pelamarCount = User::where('role', 'pelamar')->count();

        $query = User::query();

        if (in_array($role, ['admin', 'pelamar'], true)) {
            $query->where('role', $role);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search, $hasUsername) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");

                if ($hasUsername) {
                    $q->orWhere('username', 'like', "%{$search}%");
                }
            });
        }

        $users = $query
            ->orderByRaw("CASE WHEN role = 'admin' THEN 0 ELSE 1 END")
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'totalUsers' => $totalUsers,
            'adminCount' => $adminCount,
            'pelamarCount' => $pelamarCount,
            'selectedRole' => $role,
            'search' => $search,
            'hasUsername' => $hasUsername,
        ]);
    }

    public function updatePassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password baru tidak sesuai.',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('admin.users.index', $request->only(['role', 'q', 'page']))
            ->with('success', 'Password untuk akun "' . $user->name . '" berhasil diperbarui.');
    }
}


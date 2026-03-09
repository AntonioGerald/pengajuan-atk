<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query()->with('team')->orderBy('name');

        if ($request->filled('q')) {
            $q = $request->string('q')->toString();
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', '%'.$q.'%')
                    ->orWhere('email', 'like', '%'.$q.'%')
                    ->orWhere('nip', 'like', '%'.$q.'%');
            });
        }

        if ($request->filled('role') && $request->string('role')->toString() !== 'all') {
            $query->where('role', $request->string('role')->toString());
        }

        $users = $query->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        $teams = Team::query()->orderBy('nama')->get();

        return view('admin.users.create', compact('teams'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'nip' => ['nullable', 'string', 'max:255'],
            'role' => ['required', 'in:admin,operator,kepala,ketua,user'],
            'team_id' => ['nullable', 'integer', 'exists:teams,id'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return Redirect::route('admin.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function show(User $user): View
    {
        $user->load('team');

        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        $teams = Team::query()->orderBy('nama')->get();

        return view('admin.users.edit', compact('user', 'teams'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'nip' => ['nullable', 'string', 'max:255'],
            'role' => ['required', 'in:admin,operator,kepala,ketua,user'],
            'team_id' => ['nullable', 'integer', 'exists:teams,id'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return Redirect::route('admin.users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if (auth()->id() === $user->id) {
            abort(422, 'Tidak bisa menghapus akun sendiri.');
        }

        $user->delete();

        return Redirect::route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }
}

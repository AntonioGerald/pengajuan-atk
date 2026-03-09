<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(Request $request): View
    {
        $query = Team::query()->with(['ketua', 'users'])->orderBy('nama');

        if ($request->filled('q')) {
            $q = $request->string('q')->toString();
            $query->where('nama', 'like', '%'.$q.'%');
        }

        $teams = $query->paginate(15)->withQueryString();

        return view('admin.teams.index', compact('teams'));
    }

    public function create(): View
    {
        $ketuaUsers = User::query()->where('role', 'ketua')->orderBy('name')->get();

        $users = User::query()->orderBy('name')->get();

        return view('admin.teams.create', compact('ketuaUsers', 'users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'ketua_id' => ['nullable', 'integer', 'exists:users,id'],
            'member_ids' => ['nullable', 'array'],
            'member_ids.*' => ['integer', 'exists:users,id'],
        ]);

        $memberIds = $validated['member_ids'] ?? [];
        unset($validated['member_ids']);

        if (!empty($validated['ketua_id'])) {
            $memberIds = array_values(array_filter($memberIds, fn ($id) => (int) $id !== (int) $validated['ketua_id']));
        }

        $team = Team::create($validated);

        if (!empty($memberIds)) {
            User::query()->whereIn('id', $memberIds)->update(['team_id' => $team->id]);
        }

        if (!empty($team->ketua_id)) {
            User::query()->where('id', $team->ketua_id)->update(['team_id' => $team->id]);
        }

        return Redirect::route('admin.teams.index')->with('success', 'Team berhasil ditambahkan.');
    }

    public function show(Team $team): View
    {
        $team->load(['ketua', 'users']);

        return view('admin.teams.show', compact('team'));
    }

    public function edit(Team $team): View
    {
        $ketuaUsers = User::query()->where('role', 'ketua')->orderBy('name')->get();
        $users = User::query()->orderBy('name')->get();
        $team->load(['ketua', 'users']);

        return view('admin.teams.edit', compact('team', 'ketuaUsers', 'users'));
    }

    public function update(Request $request, Team $team): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'ketua_id' => ['nullable', 'integer', 'exists:users,id'],
            'member_ids' => ['nullable', 'array'],
            'member_ids.*' => ['integer', 'exists:users,id'],
        ]);

        $memberIds = $validated['member_ids'] ?? [];
        unset($validated['member_ids']);

        if (!empty($validated['ketua_id'])) {
            $memberIds = array_values(array_filter($memberIds, fn ($id) => (int) $id !== (int) $validated['ketua_id']));
        }

        $team->update($validated);

        User::query()
            ->where('team_id', $team->id)
            ->whereNotIn('id', $memberIds)
            ->update(['team_id' => null]);

        if (!empty($memberIds)) {
            User::query()->whereIn('id', $memberIds)->update(['team_id' => $team->id]);
        }

        if (!empty($team->ketua_id)) {
            User::query()->where('id', $team->ketua_id)->update(['team_id' => $team->id]);
        }

        return Redirect::route('admin.teams.index')->with('success', 'Team berhasil diperbarui.');
    }

    public function destroy(Team $team): RedirectResponse
    {
        User::query()->where('team_id', $team->id)->update(['team_id' => null]);

        $team->delete();

        return Redirect::route('admin.teams.index')->with('success', 'Team berhasil dihapus.');
    }
}

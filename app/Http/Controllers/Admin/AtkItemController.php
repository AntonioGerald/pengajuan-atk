<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AtkItemController extends Controller
{
    public function index(Request $request): View
    {
        $query = Item::query()->orderBy('nama');

        if ($request->filled('q')) {
            $q = $request->string('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('nama', 'like', '%'.$q.'%')
                    ->orWhere('satuan', 'like', '%'.$q.'%');
            });
        }

        $items = $query->paginate(15)->withQueryString();

        return view('admin.atk-items.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.atk-items.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'satuan' => ['nullable', 'string', 'max:50'],
            'stok' => ['nullable', 'integer'],
            'aktif' => ['nullable', 'boolean'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $validated['aktif'] = (bool) ($validated['aktif'] ?? false);

        if (!array_key_exists('stok', $validated) || $validated['stok'] === null) {
            $validated['stok'] = 0;
        }

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('items', 'public');
        }

        Item::create($validated);

        return Redirect::route('admin.atk-items.index')->with('success', 'Item ATK berhasil ditambahkan.');
    }

    public function edit(Item $atkItem): View
    {
        return view('admin.atk-items.edit', compact('atkItem'));
    }

    public function update(Request $request, Item $atkItem)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'satuan' => ['nullable', 'string', 'max:50'],
            'stok' => ['nullable', 'integer'],
            'aktif' => ['nullable', 'boolean'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $validated['aktif'] = (bool) ($validated['aktif'] ?? false);

        if (!array_key_exists('stok', $validated) || $validated['stok'] === null) {
            $validated['stok'] = $atkItem->stok;
        }

        if ($request->hasFile('image')) {
            $oldPath = $atkItem->image_path;
            $validated['image_path'] = $request->file('image')->store('items', 'public');

            if (!empty($oldPath)) {
                $oldPath = (string) $oldPath;
                if (!preg_match('/^https?:\/\//i', $oldPath) && !str_starts_with($oldPath, 'assets_images/')) {
                    if (Storage::disk('public')->exists($oldPath)) {
                        Storage::disk('public')->delete($oldPath);
                    }
                }
            }
        }

        $atkItem->update($validated);

        return Redirect::route('admin.atk-items.index')->with('success', 'Item ATK berhasil diperbarui.');
    }

    public function destroy(Item $atkItem)
    {
        $atkItem->delete();

        return Redirect::route('admin.atk-items.index')->with('success', 'Item ATK berhasil dihapus.');
    }
}

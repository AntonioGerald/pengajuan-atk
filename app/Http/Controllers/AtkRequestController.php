<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\AtkRequest;
use App\Models\AtkRequestItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class AtkRequestController extends Controller
{
    public function index(Request $request): View
    {
        $query = AtkRequest::query()
            ->where('requester_id', auth()->id())
            ->with(['team', 'requester'])
            ->orderByDesc('created_at');

        $requests = $query->paginate(15)->withQueryString();

        return view('atk-requests.index', compact('requests'));
    }

    public function create(): View
    {
        $items = Item::query()->where('aktif', true)->orderBy('nama')->get();

        return view('atk-requests.create', compact('items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'exists:items,id'],
            'items.*.qty_requested' => ['required', 'integer', 'min:1'],
            'catatan' => ['nullable', 'string'],
        ]);

        return DB::transaction(function () use ($validated) {
            $teamId = auth()->user()->team_id;
            if (!$teamId) {
                abort(422, 'User belum memiliki team. Set team_id terlebih dahulu.');
            }

            $atkRequest = AtkRequest::create([
                'requester_id' => auth()->id(),
                'team_id' => $teamId,
                'catatan' => $validated['catatan'] ?? null,
                'status' => 'draft',
            ]);

            foreach ($validated['items'] as $row) {
                AtkRequestItem::create([
                    'atk_request_id' => $atkRequest->id,
                    'item_id' => $row['item_id'],
                    'qty_requested' => $row['qty_requested'],
                ]);
            }

            return Redirect::route('atk-requests.index')->with('success', 'Pengajuan ATK berhasil dibuat.');
        });
    }

    public function show(AtkRequest $atkRequest): View
    {
        abort_unless($atkRequest->requester_id === auth()->id(), 403, 'Unauthorized');

        $role = strtolower((string) auth()->user()->role);
        $isKetua = $role === 'ketua';

        if ($isKetua && $atkRequest->status === 'submitted') {
            DB::transaction(function () use ($atkRequest) {
                $atkRequest->load(['items']);

                foreach ($atkRequest->items as $row) {
                    $row->update([
                        'qty_approved_ketua' => $row->qty_requested,
                    ]);
                }

                $atkRequest->update([
                    'status' => 'approved_ketua',
                    'ketua_id' => auth()->id(),
                    'ketua_decided_at' => now(),
                ]);
            });
        }

        $atkRequest->load(['team', 'items.item']);

        return view('atk-requests.show', compact('atkRequest'));
    }

    public function edit(AtkRequest $atkRequest): View
    {
        abort_unless($atkRequest->requester_id === auth()->id(), 403, 'Unauthorized');
        abort_unless($atkRequest->status === 'draft', 422, 'Hanya draft yang bisa diedit.');

        $atkRequest->load(['items.item']);
        $items = Item::query()->where('aktif', true)->orderBy('nama')->get();

        return view('atk-requests.edit', compact('atkRequest', 'items'));
    }

    public function update(Request $request, AtkRequest $atkRequest)
    {
        abort_unless($atkRequest->requester_id === auth()->id(), 403, 'Unauthorized');
        abort_unless($atkRequest->status === 'draft', 422, 'Hanya draft yang bisa diupdate.');

        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'exists:items,id'],
            'items.*.qty_requested' => ['required', 'integer', 'min:1'],
            'catatan' => ['nullable', 'string'],
        ]);

        return DB::transaction(function () use ($atkRequest, $validated) {
            AtkRequestItem::query()->where('atk_request_id', $atkRequest->id)->delete();

            $atkRequest->update([
                'catatan' => $validated['catatan'] ?? null,
            ]);

            foreach ($validated['items'] as $row) {
                AtkRequestItem::create([
                    'atk_request_id' => $atkRequest->id,
                    'item_id' => $row['item_id'],
                    'qty_requested' => $row['qty_requested'],
                ]);
            }

            return Redirect::route('atk-requests.show', $atkRequest)->with('success', 'Draft berhasil diupdate.');
        });
    }

    public function destroy(AtkRequest $atkRequest)
    {
        abort_unless($atkRequest->requester_id === auth()->id(), 403, 'Unauthorized');
        abort_unless($atkRequest->status === 'draft', 422, 'Hanya draft yang bisa dihapus.');

        return DB::transaction(function () use ($atkRequest) {
            AtkRequestItem::query()->where('atk_request_id', $atkRequest->id)->delete();
            $atkRequest->delete();

            return Redirect::route('atk-requests.index')->with('success', 'Draft berhasil dihapus.');
        });
    }

    public function submit(AtkRequest $atkRequest)
    {
        abort_unless($atkRequest->requester_id === auth()->id(), 403, 'Unauthorized');
        abort_unless($atkRequest->status === 'draft', 422, 'Hanya draft yang bisa diajukan.');

        return DB::transaction(function () use ($atkRequest) {
            $role = strtolower((string) auth()->user()->role);
            $isKetua = $role === 'ketua';

            $atkRequest->load(['items']);

            if ($isKetua) {
                foreach ($atkRequest->items as $row) {
                    $row->update([
                        'qty_approved_ketua' => $row->qty_requested,
                    ]);
                }

                $atkRequest->update([
                    'status' => 'approved_ketua',
                    'ketua_id' => auth()->id(),
                    'ketua_decided_at' => now(),
                ]);
            } else {
                $atkRequest->update([
                    'status' => 'submitted',
                ]);
            }

            return Redirect::route('atk-requests.show', $atkRequest)->with('success', 'Pengajuan berhasil diajukan.');
        });
    }
}

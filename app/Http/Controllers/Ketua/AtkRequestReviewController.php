<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\AtkRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class AtkRequestReviewController extends Controller
{
    public function index(Request $request): View
    {
        $selfSubmitted = AtkRequest::query()
            ->where('team_id', auth()->user()->team_id)
            ->where('requester_id', auth()->id())
            ->where('status', 'submitted')
            ->with(['items'])
            ->get();

        foreach ($selfSubmitted as $req) {
            DB::transaction(function () use ($req) {
                $req->load(['items']);

                foreach ($req->items as $row) {
                    $row->update([
                        'qty_approved_ketua' => $row->qty_requested,
                    ]);
                }

                $req->update([
                    'status' => 'approved_ketua',
                    'ketua_id' => auth()->id(),
                    'ketua_decided_at' => now(),
                ]);
            });
        }

        $viewMode = $request->string('view', 'inbox')->toString();

        $query = AtkRequest::query()
            ->with(['requester', 'team'])
            ->where('team_id', auth()->user()->team_id)
            ->orderByDesc('created_at');

        if ($request->filled('status') && $request->string('status')->toString() !== 'all') {
            $query->where('status', $request->string('status'));
        } else {
            if ($viewMode === 'history') {
                $query->whereIn('status', [
                    'approved_ketua',
                    'rejected_ketua',
                    'processed_operator',
                    'rejected_operator',
                    'completed',
                ]);
            } else {
                $query->whereIn('status', ['submitted']);
            }
        }

        $requests = $query->paginate(15)->withQueryString();

        return view('ketua.atk-requests.index', compact('requests', 'viewMode'));
    }

    public function show(AtkRequest $atkRequest): View
    {
        abort_unless($atkRequest->team_id === auth()->user()->team_id, 403, 'Unauthorized');

        if ($atkRequest->requester_id === auth()->id() && $atkRequest->status === 'submitted') {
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

            return Redirect::route('ketua.atk-requests.index')->with('success', 'Pengajuan Anda otomatis diteruskan ke Operator.');
        }

        $atkRequest->load(['requester', 'team', 'items.item']);

        return view('ketua.atk-requests.show', compact('atkRequest'));
    }

    public function approve(Request $request, AtkRequest $atkRequest)
    {
        abort_unless($atkRequest->team_id === auth()->user()->team_id, 403, 'Unauthorized');
        abort_unless($atkRequest->requester_id !== auth()->id(), 422, 'Request milik ketua tidak perlu di-approve.');
        abort_unless($atkRequest->status === 'submitted', 422, 'Status request tidak valid.');

        $validated = $request->validate([
            'ketua_note' => ['nullable', 'string'],
        ]);

        return DB::transaction(function () use ($atkRequest, $validated) {
            $atkRequest->load(['items']);

            foreach ($atkRequest->items as $row) {
                $row->update([
                    'qty_approved_ketua' => $row->qty_requested,
                ]);
            }

            $atkRequest->update([
                'status' => 'approved_ketua',
                'ketua_id' => auth()->id(),
                'ketua_note' => $validated['ketua_note'] ?? null,
                'ketua_decided_at' => now(),
            ]);

            return Redirect::route('ketua.atk-requests.show', $atkRequest)->with('success', 'Pengajuan berhasil disetujui.');
        });
    }

    public function reject(Request $request, AtkRequest $atkRequest)
    {
        abort_unless($atkRequest->team_id === auth()->user()->team_id, 403, 'Unauthorized');
        abort_unless($atkRequest->requester_id !== auth()->id(), 422, 'Request milik ketua tidak perlu di-reject.');
        abort_unless($atkRequest->status === 'submitted', 422, 'Status request tidak valid.');

        $validated = $request->validate([
            'ketua_note' => ['required', 'string'],
        ]);

        $atkRequest->update([
            'status' => 'rejected_ketua',
            'ketua_id' => auth()->id(),
            'ketua_note' => $validated['ketua_note'],
            'ketua_decided_at' => now(),
        ]);

        return Redirect::route('ketua.atk-requests.show', $atkRequest)->with('success', 'Pengajuan berhasil ditolak.');
    }
}

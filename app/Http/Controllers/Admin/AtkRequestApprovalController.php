<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AtkRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class AtkRequestApprovalController extends Controller
{
    public function index(Request $request): View
    {
        $query = AtkRequest::query()->with('pemohon')->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $requests = $query->paginate(15)->withQueryString();

        return view('admin.atk-requests.index', compact('requests'));
    }

    public function show(AtkRequest $atkRequest): View
    {
        $atkRequest->load(['pemohon', 'items.item']);

        return view('admin.atk-requests.show', compact('atkRequest'));
    }

    public function approve(Request $request, AtkRequest $atkRequest)
    {
        $validated = $request->validate([
            'catatan_approval' => ['nullable', 'string'],
        ]);

        $atkRequest->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'catatan_approval' => $validated['catatan_approval'] ?? null,
        ]);

        return Redirect::route('admin.atk-requests.show', $atkRequest)->with('success', 'Pengajuan berhasil disetujui.');
    }

    public function reject(Request $request, AtkRequest $atkRequest)
    {
        $validated = $request->validate([
            'catatan_approval' => ['required', 'string'],
        ]);

        $atkRequest->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'catatan_approval' => $validated['catatan_approval'],
        ]);

        return Redirect::route('admin.atk-requests.show', $atkRequest)->with('success', 'Pengajuan berhasil ditolak.');
    }
}

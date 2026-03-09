<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Exports\OperatorAtkRequestsExport;
use App\Models\AtkRequest;
use App\Models\Item;
use App\Models\ItemStockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class AtkRequestProcessController extends Controller
{
    public function index(Request $request): View
    {
        $viewMode = $request->string('view', 'inbox')->toString();

        $query = AtkRequest::query()
            ->with(['requester', 'team'])
            ->orderByDesc('created_at');

        if ($request->filled('status') && $request->string('status')->toString() !== 'all') {
            $query->where('status', $request->string('status'));
        } else {
            if ($viewMode === 'history') {
                $query->whereIn('status', ['rejected_operator', 'completed', 'processed_operator', 'processed']);
            } else {
                $query->whereIn('status', ['approved_ketua']);
            }
        }

        $requests = $query->paginate(15)->withQueryString();

        return view('operator.atk-requests.index', compact('requests', 'viewMode'));
    }

    public function exportExcel(Request $request)
    {
        $viewMode = $request->string('view', 'history')->toString();
        $status = $request->string('status', 'all')->toString();

        return Excel::download(
            new OperatorAtkRequestsExport(viewMode: $viewMode, status: $status),
            'pengajuan-atk-operator.xlsx'
        );
    }

    public function exportPdf(Request $request)
    {
        $viewMode = $request->string('view', 'history')->toString();
        $status = $request->string('status', 'all')->toString();

        $data = (new OperatorAtkRequestsExport(viewMode: $viewMode, status: $status))->collection();

        $pdf = Pdf::loadView('operator.atk-requests.export_pdf', [
            'data' => $data,
            'viewMode' => $viewMode,
            'status' => $status,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('pengajuan-atk-operator.pdf');
    }

    public function show(AtkRequest $atkRequest): View
    {
        $atkRequest->load(['requester', 'team', 'items.item']);

        return view('operator.atk-requests.show', compact('atkRequest'));
    }

    public function process(Request $request, AtkRequest $atkRequest)
    {
        abort_unless(in_array($atkRequest->status, ['approved_ketua', 'processed_operator'], true), 422, 'Status request tidak valid.');

        $validated = $request->validate([
            'operator_note' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'integer'],
            'items.*.qty_processed_operator' => ['required', 'integer', 'min:0'],
        ]);

        return DB::transaction(function () use ($atkRequest, $validated) {
            $atkRequest->load(['items.item']);

            foreach ($atkRequest->items as $row) {
                $payload = collect($validated['items'])->firstWhere('id', $row->id);
                if (!$payload) {
                    continue;
                }

                $qty = (int) $payload['qty_processed_operator'];
                $approved = $row->qty_approved_ketua;

                if ($approved !== null && $qty > (int) $approved) {
                    abort(422, 'Qty diproses melebihi qty disetujui ketua.');
                }

                $row->update([
                    'qty_processed_operator' => $qty,
                ]);

                if ($qty > 0) {
                    /** @var Item $item */
                    $item = $row->item;
                    $item->refresh();

                    if ($item->stok < $qty) {
                        abort(422, 'Stok tidak mencukupi untuk item: '.$item->nama);
                    }

                    $item->update([
                        'stok' => $item->stok - $qty,
                    ]);

                    ItemStockMovement::create([
                        'item_id' => $item->id,
                        'user_id' => auth()->id(),
                        'jenis' => 'correction',
                        'qty_delta' => -$qty,
                        'keterangan' => 'Pengeluaran untuk request #'.$atkRequest->id,
                    ]);
                }
            }

            $atkRequest->update([
                'status' => 'completed',
                'operator_id' => auth()->id(),
                'operator_note' => $validated['operator_note'] ?? null,
                'operator_decided_at' => now(),
                'completed_at' => now(),
            ]);

            return Redirect::route('operator.atk-requests.show', $atkRequest)->with('success', 'Pengajuan berhasil diproses dan diselesaikan.');
        });
    }

    public function reject(Request $request, AtkRequest $atkRequest)
    {
        abort_unless($atkRequest->status === 'approved_ketua', 422, 'Status request tidak valid.');

        $validated = $request->validate([
            'operator_note' => ['required', 'string'],
        ]);

        $atkRequest->update([
            'status' => 'rejected_operator',
            'operator_id' => auth()->id(),
            'operator_note' => $validated['operator_note'],
            'operator_decided_at' => now(),
        ]);

        return Redirect::route('operator.atk-requests.show', $atkRequest)->with('success', 'Pengajuan berhasil ditolak oleh operator.');
    }
}

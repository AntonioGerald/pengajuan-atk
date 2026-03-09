<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\AdminAtkRequestsExport;
use App\Models\AtkRequest;
use App\Models\AtkRequestItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class AtkRequestAdminController extends Controller
{
    public function index(Request $request): View
    {
        $query = AtkRequest::query()
            ->with(['requester', 'team'])
            ->orderByDesc('created_at');

        if ($request->filled('status') && $request->string('status')->toString() !== 'all') {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->string('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->string('date_to'));
        }

        $requests = $query->paginate(15)->withQueryString();

        return view('admin.atk-requests.index', compact('requests'));
    }

    public function show(AtkRequest $atkRequest): View
    {
        $atkRequest->load(['requester', 'team', 'items.item']);

        return view('admin.atk-requests.show', compact('atkRequest'));
    }

    public function destroy(AtkRequest $atkRequest)
    {
        if (!in_array($atkRequest->status, ['draft', 'submitted'], true)) {
            abort(422, 'Hanya pengajuan status draft/menunggu ketua yang bisa dihapus admin.');
        }

        $atkRequest->items()->delete();
        $atkRequest->delete();

        return Redirect::route('admin.atk-requests.index')->with('success', 'Pengajuan berhasil dihapus.');
    }

    public function exportExcel(Request $request)
    {
        $status = $request->string('status', 'all')->toString();
        $dateFrom = $request->string('date_from')->toString();
        $dateTo = $request->string('date_to')->toString();

        return Excel::download(
            new AdminAtkRequestsExport(status: $status, dateFrom: $dateFrom, dateTo: $dateTo),
            'pengajuan-atk-admin.xlsx'
        );
    }

    public function exportPdf(Request $request)
    {
        $status = $request->string('status', 'all')->toString();
        $dateFrom = $request->string('date_from')->toString();
        $dateTo = $request->string('date_to')->toString();

        $data = (new AdminAtkRequestsExport(status: $status, dateFrom: $dateFrom, dateTo: $dateTo))->collection();

        $pdf = Pdf::loadView('admin.atk-requests.export_pdf', [
            'data' => $data,
            'status' => $status,
            'dateFrom' => $dateFrom ?: null,
            'dateTo' => $dateTo ?: null,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('pengajuan-atk-admin.pdf');
    }

    public function exportSql(Request $request)
    {
        $status = $request->string('status', 'all')->toString();
        $dateFrom = $request->string('date_from')->toString();
        $dateTo = $request->string('date_to')->toString();

        $reqQuery = AtkRequest::query()->orderBy('id');
        if ($status !== 'all') {
            $reqQuery->where('status', $status);
        }

        if (!empty($dateFrom)) {
            $reqQuery->whereDate('created_at', '>=', $dateFrom);
        }
        if (!empty($dateTo)) {
            $reqQuery->whereDate('created_at', '<=', $dateTo);
        }

        $requests = $reqQuery->get([
            'id',
            'requester_id',
            'team_id',
            'catatan',
            'status',
            'ketua_id',
            'operator_id',
            'ketua_note',
            'operator_note',
            'ketua_decided_at',
            'operator_decided_at',
            'completed_at',
            'created_at',
            'updated_at',
        ]);

        $requestIds = $requests->pluck('id')->all();
        $items = AtkRequestItem::query()
            ->when(count($requestIds) > 0, fn ($q) => $q->whereIn('atk_request_id', $requestIds))
            ->orderBy('id')
            ->get([
                'id',
                'atk_request_id',
                'item_id',
                'qty_requested',
                'qty_approved_ketua',
                'qty_processed_operator',
                'created_at',
                'updated_at',
            ]);

        $escape = function ($value) {
            if ($value === null) {
                return 'NULL';
            }

            if ($value instanceof \DateTimeInterface) {
                return "'".addslashes($value->format('Y-m-d H:i:s'))."'";
            }

            if (is_int($value) || is_float($value)) {
                return (string) $value;
            }

            return "'".addslashes((string) $value)."'";
        };

        $lines = [];
        $lines[] = "-- Export atk_requests + atk_request_items";
        $lines[] = "-- Generated at: ".now()->format('Y-m-d H:i:s');
        $lines[] = "SET FOREIGN_KEY_CHECKS=0;";
        $lines[] = "";

        $lines[] = "INSERT INTO `atk_requests` (`id`,`requester_id`,`team_id`,`catatan`,`status`,`ketua_id`,`operator_id`,`ketua_note`,`operator_note`,`ketua_decided_at`,`operator_decided_at`,`completed_at`,`created_at`,`updated_at`) VALUES";
        $reqValues = [];
        foreach ($requests as $r) {
            $reqValues[] = '('.implode(',', [
                $escape($r->id),
                $escape($r->requester_id),
                $escape($r->team_id),
                $escape($r->catatan),
                $escape($r->status),
                $escape($r->ketua_id),
                $escape($r->operator_id),
                $escape($r->ketua_note),
                $escape($r->operator_note),
                $escape($r->ketua_decided_at),
                $escape($r->operator_decided_at),
                $escape($r->completed_at),
                $escape($r->created_at),
                $escape($r->updated_at),
            ]).')';
        }
        if (count($reqValues) === 0) {
            $lines[] = "(NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);";
        } else {
            $lines[] = implode(",\n", $reqValues).";";
        }

        $lines[] = "";
        $lines[] = "INSERT INTO `atk_request_items` (`id`,`atk_request_id`,`item_id`,`qty_requested`,`qty_approved_ketua`,`qty_processed_operator`,`created_at`,`updated_at`) VALUES";
        $itemValues = [];
        foreach ($items as $it) {
            $itemValues[] = '('.implode(',', [
                $escape($it->id),
                $escape($it->atk_request_id),
                $escape($it->item_id),
                $escape($it->qty_requested),
                $escape($it->qty_approved_ketua),
                $escape($it->qty_processed_operator),
                $escape($it->created_at),
                $escape($it->updated_at),
            ]).')';
        }
        if (count($itemValues) === 0) {
            $lines[] = "(NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);";
        } else {
            $lines[] = implode(",\n", $itemValues).";";
        }

        $lines[] = "";
        $lines[] = "SET FOREIGN_KEY_CHECKS=1;";

        $sql = implode("\n", $lines)."\n";

        return Response::make($sql, 200, [
            'Content-Type' => 'application/sql; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="pengajuan-atk-admin.sql"',
        ]);
    }
}

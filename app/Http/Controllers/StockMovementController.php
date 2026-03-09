<?php

namespace App\Http\Controllers;

use App\Exports\StockMovementsExport;
use App\Models\Item;
use App\Models\ItemStockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class StockMovementController extends Controller
{
    public function index(Request $request): View
    {
        $query = Item::query()->orderBy('nama');

        if ($request->filled('q')) {
            $q = $request->string('q')->toString();
            $query->where('nama', 'like', '%'.$q.'%');
        }

        $items = $query->paginate(15)->withQueryString();

        $allItems = Item::query()
            ->orderBy('nama')
            ->get(['id', 'nama', 'stok', 'satuan']);

        $movements = ItemStockMovement::query()
            ->with(['item', 'user'])
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();

        return view('stok.index', compact('items', 'allItems', 'movements'));
    }

    public function createBulk(Request $request): View
    {
        $allItems = Item::query()
            ->orderBy('nama')
            ->get(['id', 'nama', 'stok', 'satuan']);

        $presetItemId = $request->integer('item_id') ?: null;

        return view('stok.create', compact('allItems', 'presetItemId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => ['required', 'integer', 'exists:items,id'],
            'direction' => ['required', 'in:in,out'],
            'qty' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $qty = (int) $validated['qty'];
        $delta = $validated['direction'] === 'in' ? $qty : -$qty;

        return DB::transaction(function () use ($validated, $delta) {
            $item = Item::query()->whereKey($validated['item_id'])->lockForUpdate()->firstOrFail();

            if ($item->stok + $delta < 0) {
                abort(422, 'Stok tidak mencukupi untuk pengurangan.');
            }

            $item->update([
                'stok' => $item->stok + $delta,
            ]);

            ItemStockMovement::create([
                'item_id' => $item->id,
                'user_id' => auth()->id(),
                'jenis' => 'adjustment',
                'qty_delta' => $delta,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            return Redirect::route('stok.index')->with('success', 'Mutasi stok berhasil disimpan.');
        });
    }

    public function storeBulk(Request $request)
    {
        $validated = $request->validate([
            'movements' => ['required', 'array', 'min:1'],
            'movements.*.item_id' => ['required', 'integer', 'exists:items,id'],
            'movements.*.direction' => ['required', 'in:in,out'],
            'movements.*.qty' => ['required', 'integer', 'min:1'],
            'movements.*.keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        return DB::transaction(function () use ($validated) {
            foreach ($validated['movements'] as $row) {
                $qty = (int) $row['qty'];
                $delta = $row['direction'] === 'in' ? $qty : -$qty;

                $item = Item::query()->whereKey($row['item_id'])->lockForUpdate()->firstOrFail();

                if ($item->stok + $delta < 0) {
                    abort(422, 'Stok tidak mencukupi untuk pengurangan pada item: '.$item->nama);
                }

                $item->update([
                    'stok' => $item->stok + $delta,
                ]);

                ItemStockMovement::create([
                    'item_id' => $item->id,
                    'user_id' => auth()->id(),
                    'jenis' => 'adjustment',
                    'qty_delta' => $delta,
                    'keterangan' => $row['keterangan'] ?? null,
                ]);
            }

            return Redirect::route('stok.index')->with('success', 'Mutasi stok berhasil disimpan.');
        });
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new StockMovementsExport(), 'mutasi-stok.xlsx');
    }

    public function exportSql(Request $request)
    {
        $rows = ItemStockMovement::query()
            ->orderBy('id')
            ->get(['id', 'item_id', 'user_id', 'jenis', 'qty_delta', 'keterangan', 'created_at', 'updated_at']);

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
        $lines[] = "-- Export item_stock_movements";
        $lines[] = "-- Generated at: ".now()->format('Y-m-d H:i:s');
        $lines[] = "";
        $lines[] = "INSERT INTO `item_stock_movements` (`id`,`item_id`,`user_id`,`jenis`,`qty_delta`,`keterangan`,`created_at`,`updated_at`) VALUES";

        $values = [];
        foreach ($rows as $r) {
            $values[] = '('.implode(',', [
                $escape($r->id),
                $escape($r->item_id),
                $escape($r->user_id),
                $escape($r->jenis),
                $escape($r->qty_delta),
                $escape($r->keterangan),
                $escape($r->created_at),
                $escape($r->updated_at),
            ]).')';
        }

        if (count($values) === 0) {
            $lines[] = "(NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);";
        } else {
            $lines[] = implode(",\n", $values).";";
        }

        $sql = implode("\n", $lines)."\n";

        return response($sql, 200, [
            'Content-Type' => 'application/sql; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="mutasi-stok.sql"',
        ]);
    }

    public function exportPdf(Request $request)
    {
        $data = (new StockMovementsExport())->collection();

        $pdf = Pdf::loadView('stok.export_pdf', [
            'data' => $data,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('mutasi-stok.pdf');
    }
}

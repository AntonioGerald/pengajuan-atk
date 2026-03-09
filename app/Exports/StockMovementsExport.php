<?php

namespace App\Exports;

use App\Models\ItemStockMovement;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StockMovementsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection(): Collection
    {
        return ItemStockMovement::query()
            ->with(['item', 'user'])
            ->orderByDesc('created_at')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Waktu',
            'Item',
            'Jenis',
            'Delta',
            'Keterangan',
            'Oleh',
        ];
    }

    public function map($row): array
    {
        /** @var \App\Models\ItemStockMovement $row */
        return [
            optional($row->created_at)->format('d/m/Y H:i'),
            $row->item?->nama,
            $row->jenis,
            $row->qty_delta,
            $row->keterangan,
            $row->user?->name,
        ];
    }
}

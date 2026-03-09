<?php

namespace App\Exports;

use App\Models\AtkRequest;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AdminAtkRequestsExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(
        public string $status = 'all',
        public string $dateFrom = '',
        public string $dateTo = '',
    ) {
    }

    public function collection(): Collection
    {
        $query = AtkRequest::query()
            ->with(['requester', 'team', 'items.item', 'ketua', 'operator'])
            ->orderByDesc('created_at');

        if ($this->status !== 'all') {
            $query->where('status', $this->status);
        }

        if (!empty($this->dateFrom)) {
            $query->whereDate('created_at', '>=', $this->dateFrom);
        }
        if (!empty($this->dateTo)) {
            $query->whereDate('created_at', '<=', $this->dateTo);
        }

        return $query->get()->flatMap(function (AtkRequest $req) {
            return $req->items->map(function ($row) use ($req) {
                return [
                    'request' => $req,
                    'itemRow' => $row,
                ];
            });
        });
    }

    public function headings(): array
    {
        return [
            'ID Pengajuan',
            'Tanggal Pengajuan',
            'Requester',
            'Team',
            'Status',
            'Catatan Pengajuan',
            'Item',
            'Qty Diminta',
            'Qty Disetujui Ketua',
            'Qty Diproses Operator',
            'Catatan Ketua',
            'Catatan Operator',
        ];
    }

    public function map($row): array
    {
        $req = $row['request'];
        $itemRow = $row['itemRow'];

        return [
            $req->id,
            optional($req->created_at)->format('d/m/Y H:i'),
            $req->requester?->name,
            $req->team?->nama,
            $req->status,
            $req->catatan,
            $itemRow->item?->nama,
            $itemRow->qty_requested,
            $itemRow->qty_approved_ketua,
            $itemRow->qty_processed_operator,
            $req->ketua_note,
            $req->operator_note,
        ];
    }
}

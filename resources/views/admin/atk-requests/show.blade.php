<x-app-layout>
    @section('title', 'Admin - Detail Pengajuan ATK')

    <x-slot name="header">
        <h2 class="fw-semibold fs-4 text-dark m-0">Detail Pengajuan ATK (Admin)</h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="fw-semibold">Request #{{ $atkRequest->id }}</div>
                            <div class="text-muted small">Requester: {{ $atkRequest->requester?->name }}</div>
                            <div class="text-muted small">Team: {{ $atkRequest->team?->nama }}</div>
                            <div class="text-muted small">Status: <x-status-badge :status="$atkRequest->status" /></div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.atk-requests.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>

                            @if(in_array($atkRequest->status, ['draft','submitted'], true))
                                <form method="POST" action="{{ route('admin.atk-requests.destroy', $atkRequest) }}" class="d-inline" onsubmit="return confirm('Hapus pengajuan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <div class="fw-semibold mb-1">Catatan Pengajuan</div>
                    <div class="text-muted mb-3">{{ $atkRequest->catatan ?: '-' }}</div>

                    <div class="fw-semibold mb-2">Items</div>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th class="text-end" style="width:140px">Qty Request</th>
                                    <th class="text-end" style="width:160px">Qty Approve Ketua</th>
                                    <th class="text-end" style="width:160px">Qty Diproses Operator</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($atkRequest->items as $row)
                                    <tr>
                                        <td>{{ $row->item?->nama }}</td>
                                        <td class="text-end">{{ $row->qty_requested }}</td>
                                        <td class="text-end">{{ $row->qty_approved_ketua ?? '-' }}</td>
                                        <td class="text-end">{{ $row->qty_processed_operator ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

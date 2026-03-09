<x-app-layout>
    @section('title', 'Review Pengajuan ATK')

    <x-slot name="header">
        <h2 class="fw-semibold fs-4 text-dark m-0">Review Pengajuan ATK</h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="btn-group" role="group" aria-label="View mode">
                    <a href="{{ route('ketua.atk-requests.index', array_merge(request()->except('page'), ['view' => 'inbox'])) }}" class="btn btn-sm {{ ($viewMode ?? 'inbox') === 'inbox' ? 'btn-secondary-brand' : 'btn-outline-secondary' }}">Inbox</a>
                    <a href="{{ route('ketua.atk-requests.index', array_merge(request()->except('page'), ['view' => 'history'])) }}" class="btn btn-sm {{ ($viewMode ?? 'inbox') === 'history' ? 'btn-secondary-brand' : 'btn-outline-secondary' }}">History</a>
                </div>

                <form method="GET" class="d-flex gap-2">
                    <input type="hidden" name="view" value="{{ $viewMode ?? request('view','inbox') }}">
                    <select name="status" class="form-select form-select-sm" style="width:220px">
                        <option value="all" {{ request('status','all') === 'all' ? 'selected' : '' }}>Semua status</option>
                        <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Menunggu Ketua</option>
                        <option value="approved_ketua" {{ request('status') === 'approved_ketua' ? 'selected' : '' }}>Disetujui Ketua</option>
                        <option value="rejected_ketua" {{ request('status') === 'rejected_ketua' ? 'selected' : '' }}>Ditolak Ketua</option>
                        <option value="processed_operator" {{ request('status') === 'processed_operator' ? 'selected' : '' }}>Diproses Operator</option>
                        <option value="rejected_operator" {{ request('status') === 'rejected_operator' ? 'selected' : '' }}>Ditolak Operator</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-outline-secondary">Filter</button>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Requester</th>
                            <th>Team</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $row)
                            <tr>
                                <td>{{ $row->id }}</td>
                                <td>{{ $row->requester?->name }}</td>
                                <td>{{ $row->team?->nama }}</td>
                                <td><x-status-badge :status="$row->status" /></td>
                                <td class="text-end">
                                    <a href="{{ route('ketua.atk-requests.show', $row) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada pengajuan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-2">
                {{ $requests->links() }}
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    @section('title', 'Proses Pengajuan ATK')

    <x-slot name="header">
        <h2 class="fw-semibold fs-4 text-dark m-0">Proses Pengajuan ATK</h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="btn-group" role="group" aria-label="View mode">
                    <a href="{{ route('operator.atk-requests.index', array_merge(request()->except('page'), ['view' => 'inbox'])) }}" class="btn btn-sm {{ ($viewMode ?? 'inbox') === 'inbox' ? 'btn-secondary-brand' : 'btn-outline-secondary' }}">Inbox</a>
                    <a href="{{ route('operator.atk-requests.index', array_merge(request()->except('page'), ['view' => 'history'])) }}" class="btn btn-sm {{ ($viewMode ?? 'inbox') === 'history' ? 'btn-secondary-brand' : 'btn-outline-secondary' }}">History</a>
                </div>

                @if (($viewMode ?? request('view','inbox')) === 'history')
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle d-inline-flex align-items-center gap-1" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="border:1px solid #ced4da;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                            Export
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('operator.atk-requests.export.excel', request()->except('page')) }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="16" y2="17"/><line x1="10" y1="9" x2="10" y2="9"/></svg>
                                    Excel
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('operator.atk-requests.export.pdf', request()->except('page')) }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><path d="M9 15h6"/><path d="M9 18h6"/></svg>
                                    PDF
                                </a>
                            </li>
                        </ul>
                    </div>
                @endif

                <form method="GET" class="d-flex gap-2">
                    <input type="hidden" name="view" value="{{ $viewMode ?? request('view','inbox') }}">
                    <select name="status" class="form-select form-select-sm" style="width:220px">
                        <option value="all" {{ request('status','all') === 'all' ? 'selected' : '' }}>Semua status</option>
                        <option value="approved_ketua" {{ request('status') === 'approved_ketua' ? 'selected' : '' }}>Menunggu Operator</option>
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
                                    <a href="{{ route('operator.atk-requests.show', $row) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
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

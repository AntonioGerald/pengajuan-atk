<x-app-layout>
    @section('title', 'Admin - Pengajuan ATK')

    <x-slot name="header">
        <h2 class="fw-semibold fs-4 text-dark m-0">Pengajuan ATK (Admin)</h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
                        <form method="GET" class="d-flex flex-column flex-md-row align-items-md-end gap-2 m-0">
                            <div>
                                <label class="form-label mb-1">Status</label>
                                @php
                                    $status = request('status', 'all');
                                @endphp
                                <select name="status" class="form-select form-select-sm">
                                    <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua</option>
                                    <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="submitted" {{ $status === 'submitted' ? 'selected' : '' }}>Menunggu Ketua</option>
                                    <option value="approved_ketua" {{ $status === 'approved_ketua' ? 'selected' : '' }}>Menunggu Operator</option>
                                    <option value="rejected_ketua" {{ $status === 'rejected_ketua' ? 'selected' : '' }}>Ditolak Ketua</option>
                                    <option value="rejected_operator" {{ $status === 'rejected_operator' ? 'selected' : '' }}>Ditolak Operator</option>
                                    <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Selesai</option>
                                    <option value="processed_operator" {{ $status === 'processed_operator' ? 'selected' : '' }}>Selesai (Legacy)</option>
                                    <option value="processed" {{ $status === 'processed' ? 'selected' : '' }}>Selesai (Legacy)</option>
                                </select>
                            </div>

                            <div>
                                <label class="form-label mb-1">Dari</label>
                                <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm">
                            </div>

                            <div>
                                <label class="form-label mb-1">Sampai</label>
                                <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm">
                            </div>

                            <div class="ms-md-auto">
                                <button class="btn btn-sm btn-outline-secondary" type="submit">Filter</button>
                            </div>
                        </form>

                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle d-inline-flex align-items-center gap-1" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="border:1px solid #ced4da;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                Export
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" style="min-width: 180px;">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('admin.atk-requests.export.excel', request()->query()) }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="16" y2="17"/><line x1="10" y1="9" x2="10" y2="9"/></svg>
                                        <span>Excel</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('admin.atk-requests.export.pdf', request()->query()) }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><path d="M9 15h6"/><path d="M9 18h6"/></svg>
                                        <span>PDF</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('admin.atk-requests.export.sql', request()->query()) }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5V19c0 1.66 4.03 3 9 3s9-1.34 9-3V5"/><path d="M3 12c0 1.66 4.03 3 9 3s9-1.34 9-3"/></svg>
                                        <span>SQL</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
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
                                        <td>{{ $row->team?->nama ?? '-' }}</td>
                                        <td><x-status-badge :status="$row->status" /></td>
                                        <td class="text-end">
                                            <a href="{{ route('admin.atk-requests.show', $row) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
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
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    @section('title', 'Detail Pengajuan ATK')

    <x-slot name="header">
        <h2 class="fw-semibold fs-4 text-dark m-0">Detail Pengajuan ATK (Ketua)</h2>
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
                        <a href="{{ route('ketua.atk-requests.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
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
                                    <th class="text-end" style="width:160px">Qty Approve</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($atkRequest->items as $row)
                                    <tr>
                                        <td>{{ $row->item?->nama }}</td>
                                        <td class="text-end">{{ $row->qty_requested }}</td>
                                        <td class="text-end">{{ $row->qty_approved_ketua ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <hr>

                    <form method="POST" action="{{ route('ketua.atk-requests.approve', $atkRequest) }}" id="ketuaDecisionForm">
                        @csrf

                        <div class="mb-2 fw-semibold">Catatan Ketua</div>

                        <div class="mb-3">
                            <label class="form-label">Catatan (opsional untuk approve, wajib untuk reject)</label>
                            <textarea name="ketua_note" id="ketua_note" class="form-control @error('ketua_note') is-invalid @enderror" rows="3">{{ old('ketua_note') }}</textarea>
                            @error('ketua_note')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-secondary-brand" data-action="approve" data-action-url="{{ route('ketua.atk-requests.approve', $atkRequest) }}" {{ $atkRequest->status !== 'submitted' ? 'disabled' : '' }}>Approve</button>
                            <button type="button" class="btn btn-outline-danger" data-action="reject" data-action-url="{{ route('ketua.atk-requests.reject', $atkRequest) }}" {{ $atkRequest->status !== 'submitted' ? 'disabled' : '' }}>Reject</button>
                        </div>
                    </form>

                    <div class="modal fade" id="ketuaConfirmModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="ketuaConfirmTitle">Konfirmasi</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body" id="ketuaConfirmBody">
                                    Lanjutkan aksi?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="button" class="btn" id="ketuaConfirmSubmit">Ya, Lanjutkan</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script>
                        (function () {
                            const form = document.getElementById('ketuaDecisionForm');
                            const note = document.getElementById('ketua_note');
                            const modalEl = document.getElementById('ketuaConfirmModal');
                            const titleEl = document.getElementById('ketuaConfirmTitle');
                            const bodyEl = document.getElementById('ketuaConfirmBody');
                            const submitBtn = document.getElementById('ketuaConfirmSubmit');
                            if (!form || !note) return;

                            let pendingAction = null;
                            let pendingUrl = null;

                            form.addEventListener('click', function (e) {
                                const btn = e.target.closest('button[data-action]');
                                if (!btn) return;

                                pendingAction = btn.dataset.action;
                                pendingUrl = btn.dataset.actionUrl;

                                if (pendingAction === 'reject') {
                                    note.required = true;
                                } else {
                                    note.required = false;
                                }

                                if (!modalEl || !submitBtn || !titleEl || !bodyEl || !window.bootstrap) {
                                    form.action = pendingUrl || form.action;
                                    form.submit();
                                    return;
                                }

                                if (pendingAction === 'approve') {
                                    titleEl.textContent = 'Konfirmasi Approve';
                                    bodyEl.textContent = 'Approve pengajuan ini?';
                                    submitBtn.className = 'btn btn-secondary-brand';
                                } else {
                                    titleEl.textContent = 'Konfirmasi Reject';
                                    bodyEl.textContent = 'Reject pengajuan ini?';
                                    submitBtn.className = 'btn btn-outline-danger';
                                }

                                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                                modal.show();
                            });

                            if (submitBtn && modalEl) {
                                submitBtn.addEventListener('click', function () {
                                    if (pendingAction === 'reject') {
                                        note.required = true;
                                    } else {
                                        note.required = false;
                                    }

                                    if (pendingUrl) {
                                        form.action = pendingUrl;
                                    }

                                    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                                    modal.hide();
                                    form.submit();
                                });
                            }
                        })();
                    </script>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

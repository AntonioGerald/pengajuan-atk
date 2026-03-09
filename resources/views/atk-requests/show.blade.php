<x-app-layout>
    @section('title', 'Detail Pengajuan ATK')

    <x-slot name="header">
        <h2 class="fw-semibold fs-4 text-dark m-0">Detail Pengajuan ATK</h2>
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
                            <div class="text-muted small">Team: {{ $atkRequest->team?->nama ?? '-' }}</div>
                            <div class="text-muted small">Status: <x-status-badge :status="$atkRequest->status" /></div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('atk-requests.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
                            @if($atkRequest->status === 'draft')
                                <a href="{{ route('atk-requests.edit', $atkRequest) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            @endif
                        </div>
                    </div>

                    <hr>
                    <div class="fw-semibold mb-2">Item</div>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th style="width:120px">Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($atkRequest->items as $row)
                                    <tr>
                                        <td>{{ $row->item?->nama }}</td>
                                        <td>{{ $row->qty_requested }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center text-muted">Tidak ada item.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="fw-semibold mb-1">Catatan Pengajuan</div>
                    <div class="text-muted mb-3">{{ $atkRequest->catatan ?: '-' }}</div>

                    @if($atkRequest->status === 'draft')
                        <div class="d-flex justify-content-between mt-3">
                            <form method="POST" action="{{ route('atk-requests.destroy', $atkRequest) }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-outline-danger" data-confirm="delete" onclick="openConfirmModal(this)">Hapus Draft</button>
                            </form>

                            <form method="POST" action="{{ route('atk-requests.submit', $atkRequest) }}">
                                @csrf
                                <button type="button" class="btn btn-secondary-brand" data-confirm="submit" onclick="openConfirmModal(this)">Submit</button>
                            </form>
                        </div>

                        <div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="confirmModalTitle">Konfirmasi</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body" id="confirmModalBody">Apakah Anda yakin?</div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="button" class="btn" id="confirmModalOk">Ya</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <script>
                            let __pendingForm = null;

                            function openConfirmModal(btn) {
                                __pendingForm = btn.closest('form');
                                const type = btn.getAttribute('data-confirm');

                                const modalEl = document.getElementById('confirmModal');
                                const titleEl = document.getElementById('confirmModalTitle');
                                const bodyEl = document.getElementById('confirmModalBody');
                                const okBtn = document.getElementById('confirmModalOk');

                                if (type === 'delete') {
                                    titleEl.textContent = 'Hapus Draft';
                                    bodyEl.textContent = 'Hapus draft ini? Tindakan ini tidak bisa dibatalkan.';
                                    okBtn.className = 'btn btn-outline-danger';
                                    okBtn.textContent = 'Hapus';
                                } else {
                                    titleEl.textContent = 'Submit Pengajuan';
                                    bodyEl.textContent = 'Ajukan pengajuan ini? Setelah diajukan tidak bisa diedit.';
                                    okBtn.className = 'btn btn-secondary-brand';
                                    okBtn.textContent = 'Submit';
                                }

                                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                                modal.show();
                            }

                            document.getElementById('confirmModalOk').addEventListener('click', function () {
                                if (__pendingForm) {
                                    __pendingForm.submit();
                                }
                            });
                        </script>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

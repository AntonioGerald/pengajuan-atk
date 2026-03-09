<x-app-layout>
    @section('title', 'Pengajuan ATK')

    <x-slot name="header">
        <h2 class="fw-semibold fs-4 text-dark m-0">Pengajuan ATK</h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="text-muted">Daftar pengajuan milik Anda.</div>
                <a href="{{ route('atk-requests.create') }}" class="btn btn-sm btn-secondary-brand">Buat Pengajuan</a>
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
                                    <a href="{{ route('atk-requests.show', $row) }}" class="btn btn-sm btn-outline-secondary" aria-label="Detail">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8ZM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/>
                                            <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5ZM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0Z"/>
                                        </svg>
                                    </a>
                                    @if($row->status === 'draft')
                                        <a href="{{ route('atk-requests.edit', $row) }}" class="btn btn-sm btn-outline-secondary" aria-label="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M15.502 1.94a.5.5 0 0 1 0 .706l-1.439 1.439-2.122-2.122L13.38.523a.5.5 0 0 1 .707 0l1.414 1.414z"/>
                                                <path d="M14.061 4.085 11.94 1.964 4.854 9.05a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l7.207-7.207z"/>
                                                <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a.5.5 0 0 0 0-1h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 0-1 0v11z"/>
                                            </svg>
                                        </a>
                                        <form action="{{ route('atk-requests.submit', $row) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="button" class="btn btn-sm btn-secondary-brand" aria-label="Submit" data-confirm="submit" onclick="openConfirmModal(this)">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                    <path d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-2.257-3.712-3.712-2.257a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54.11ZM6.636 10.07l2.761 4.338L14.13 2.576 6.636 10.07Zm6.787-8.201L1.591 6.603l4.338 2.761 7.494-7.494Z"/>
                                                </svg>
                                            </button>
                                        </form>
                                        <form action="{{ route('atk-requests.destroy', $row) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-outline-danger" aria-label="Hapus" data-confirm="delete" onclick="openConfirmModal(this)">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                    <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z"/>
                                                    <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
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
        </div>
    </div>
</x-app-layout>

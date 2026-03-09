<x-app-layout>
    @section('title', 'Edit Draft Pengajuan ATK')

    <x-slot name="header">
        <h2 class="fw-semibold fs-4 text-dark m-0">Edit Draft Pengajuan ATK</h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('atk-requests.update', $atkRequest) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Catatan Pengajuan (opsional)</label>
                            <textarea name="catatan" class="form-control @error('catatan') is-invalid @enderror" rows="3" placeholder="Catatan umum untuk pengajuan ini">{{ old('catatan', $atkRequest->catatan) }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-2 fw-semibold">Item ATK</div>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle" id="items-table">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th style="width:140px">Qty</th>
                                        <th style="width:90px"></th>
                                    </tr>
                                </thead>
                                <tbody id="items-tbody">
                                    @php
                                        $oldItems = old('items');
                                        if (is_array($oldItems)) {
                                            $rows = $oldItems;
                                        } else {
                                            $rows = $atkRequest->items->map(function ($r) {
                                                return [
                                                    'item_id' => $r->item_id,
                                                    'qty_requested' => $r->qty_requested,
                                                ];
                                            })->values()->all();

                                            if (count($rows) === 0) {
                                                $rows = [ ['item_id' => '', 'qty_requested' => 1 ] ];
                                            }
                                        }
                                    @endphp

                                    @foreach($rows as $i => $row)
                                        <tr class="item-row">
                                            <td>
                                                <select name="items[{{ $i }}][item_id]" class="form-select form-select-sm @error('items.'.$i.'.item_id') is-invalid @enderror" required>
                                                    <option value="">-- Pilih item --</option>
                                                    @foreach($items as $item)
                                                        <option value="{{ $item->id }}" {{ (string)($row['item_id'] ?? '') === (string)$item->id ? 'selected' : '' }}>
                                                            {{ $item->nama }} (Stok: {{ $item->stok }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('items.'.$i.'.item_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </td>
                                            <td>
                                                <input type="number" name="items[{{ $i }}][qty_requested]" class="form-control form-control-sm @error('items.'.$i.'.qty_requested') is-invalid @enderror" value="{{ $row['qty_requested'] ?? 1 }}" min="1" required>
                                                @error('items.'.$i.'.qty_requested')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </td>
                                            <td class="text-end">
                                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeRow(this)" aria-label="Hapus baris">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                        <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z"/>
                                                        <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z"/>
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-end mb-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addRow()" aria-label="Tambah baris">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4Z"/>
                                </svg>
                                <span class="ms-1">Tambah Baris</span>
                            </button>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('atk-requests.show', $atkRequest) }}" class="btn btn-outline-secondary">Kembali</a>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-secondary-brand">Simpan Draft</button>
                            </div>
                        </div>
                    </form>

                    <template id="row-template">
                        <tr class="item-row">
                            <td>
                                <select name="items[__INDEX__][item_id]" class="form-select form-select-sm" required>
                                    <option value="">-- Pilih item --</option>
                                    @foreach($items as $item)
                                        <option value="{{ $item->id }}">
                                            {{ $item->nama }} (Stok: {{ $item->stok }})
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="number" name="items[__INDEX__][qty_requested]" class="form-control form-control-sm" value="1" min="1" required>
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeRow(this)" aria-label="Hapus baris">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z"/>
                                        <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z"/>
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    </template>

                    <script>
                        window.__atkItemsIndex = {{ count($rows) }};

                        function addRow() {
                            const template = document.getElementById('row-template');
                            const html = template.innerHTML.replaceAll('__INDEX__', String(window.__atkItemsIndex));
                            window.__atkItemsIndex++;
                            document.getElementById('items-tbody').insertAdjacentHTML('beforeend', html);
                        }

                        function removeRow(btn) {
                            const tbody = document.getElementById('items-tbody');
                            const rows = tbody.querySelectorAll('.item-row');
                            if (rows.length <= 1) {
                                return;
                            }
                            btn.closest('tr').remove();
                        }
                    </script>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

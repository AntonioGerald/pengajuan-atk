<x-app-layout>
    @section('title', 'Tambah Perubahan Stok')

    <x-slot name="header">
        <h2 class="fw-semibold fs-4 text-dark m-0">Tambah Perubahan Stok</h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="text-muted">Isi perubahan stok lalu klik simpan.</div>
                        <a href="{{ route('stok.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
                    </div>

                    <form method="POST" action="{{ route('stok.mutasi.bulk') }}" id="bulkMutasiForm">
                        @csrf

                        <div class="table-responsive">
                            <table class="table table-sm align-middle" id="bulkMutasiTable">
                                <thead>
                                    <tr>
                                        <th style="width:45%">Item</th>
                                        <th style="width:18%">Arah</th>
                                        <th style="width:15%">Qty</th>
                                        <th style="width:22%">Keterangan</th>
                                        <th style="width:40px"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(old('movements'))
                                        @foreach(old('movements') as $i => $row)
                                            <tr>
                                                <td>
                                                    <select name="movements[{{ $i }}][item_id]" class="form-select form-select-sm" required>
                                                        <option value="">- pilih item -</option>
                                                        @foreach($allItems as $it)
                                                            <option value="{{ $it->id }}" {{ (string)($row['item_id'] ?? '') === (string)$it->id ? 'selected' : '' }}>
                                                                {{ $it->nama }} (stok: {{ $it->stok }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <select name="movements[{{ $i }}][direction]" class="form-select form-select-sm" required>
                                                        <option value="in" {{ ($row['direction'] ?? '') === 'in' ? 'selected' : '' }}>Tambah</option>
                                                        <option value="out" {{ ($row['direction'] ?? '') === 'out' ? 'selected' : '' }}>Kurang</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="number" name="movements[{{ $i }}][qty]" class="form-control form-control-sm" min="1" value="{{ $row['qty'] ?? '' }}" required>
                                                </td>
                                                <td>
                                                    <input type="text" name="movements[{{ $i }}][keterangan]" class="form-control form-control-sm" value="{{ $row['keterangan'] ?? '' }}" placeholder="Opsional">
                                                </td>
                                                <td class="text-end">
                                                    <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row" title="Hapus">&times;</button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="btnAddBulkRow">Tambah Baris</button>
                            <button type="submit" class="btn btn-secondary-brand">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const tableBody = document.querySelector('#bulkMutasiTable tbody');
            const btnAddRow = document.getElementById('btnAddBulkRow');

            if (!tableBody || !btnAddRow) return;

            const items = @json($allItems->map(fn($i) => [
                'id' => $i->id,
                'text' => $i->nama.' (stok: '.$i->stok.')',
            ]));

            const presetItemId = @json($presetItemId);

            function rowTemplate(index, preset = '') {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>
                        <select name="movements[${index}][item_id]" class="form-select form-select-sm" required>
                            <option value="">- pilih item -</option>
                            ${items.map(i => `<option value="${i.id}">${String(i.text).replace(/</g,'&lt;')}</option>`).join('')}
                        </select>
                    </td>
                    <td>
                        <select name="movements[${index}][direction]" class="form-select form-select-sm" required>
                            <option value="in">Tambah</option>
                            <option value="out">Kurang</option>
                        </select>
                    </td>
                    <td>
                        <input type="number" name="movements[${index}][qty]" class="form-control form-control-sm" min="1" required>
                    </td>
                    <td>
                        <input type="text" name="movements[${index}][keterangan]" class="form-control form-control-sm" placeholder="Opsional">
                    </td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row" title="Hapus">&times;</button>
                    </td>
                `;

                if (preset) {
                    const select = tr.querySelector('select');
                    if (select) select.value = String(preset);
                }

                return tr;
            }

            function rebuildNames() {
                const rows = Array.from(tableBody.querySelectorAll('tr'));
                rows.forEach((tr, idx) => {
                    const itemSel = tr.querySelector('select[name^="movements"][name$="[item_id]"]');
                    const dirSel = tr.querySelector('select[name^="movements"][name$="[direction]"]');
                    const qtyInp = tr.querySelector('input[name^="movements"][name$="[qty]"]');
                    const ketInp = tr.querySelector('input[name^="movements"][name$="[keterangan]"]');
                    if (itemSel) itemSel.name = `movements[${idx}][item_id]`;
                    if (dirSel) dirSel.name = `movements[${idx}][direction]`;
                    if (qtyInp) qtyInp.name = `movements[${idx}][qty]`;
                    if (ketInp) ketInp.name = `movements[${idx}][keterangan]`;
                });
            }

            function addRow(preset = '') {
                const index = tableBody.querySelectorAll('tr').length;
                tableBody.appendChild(rowTemplate(index, preset));
            }

            btnAddRow.addEventListener('click', () => addRow());

            tableBody.addEventListener('click', (e) => {
                const btn = e.target.closest('.btn-remove-row');
                if (!btn) return;
                const tr = btn.closest('tr');
                if (tr) tr.remove();
                rebuildNames();
            });

            if (tableBody.querySelectorAll('tr').length === 0) {
                addRow(presetItemId || '');
            }
        })();
    </script>
</x-app-layout>

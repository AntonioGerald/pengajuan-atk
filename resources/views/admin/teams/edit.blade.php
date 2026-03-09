<x-app-layout>
    @section('title', 'Admin - Edit Team')

    <x-slot name="header">
        <h2 class="fw-semibold fs-4 text-dark m-0">Edit Team</h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            <form method="POST" action="{{ route('admin.teams.update', $team) }}">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-12 col-lg-5">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <div class="fw-semibold mb-3">Info Team</div>

                                <div class="mb-3">
                                    <label class="form-label">Nama Team</label>
                                    <input type="text" name="nama" value="{{ old('nama', $team->nama) }}" class="form-control @error('nama') is-invalid @enderror" required>
                                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Ketua (opsional)</label>
                                    <select name="ketua_id" class="form-select @error('ketua_id') is-invalid @enderror" id="ketuaSelect">
                                        <option value="">-</option>
                                        @foreach($ketuaUsers as $u)
                                            <option value="{{ $u->id }}" {{ old('ketua_id', $team->ketua_id)==$u->id?'selected':'' }}>{{ $u->name }} ({{ $u->email }})</option>
                                        @endforeach
                                    </select>
                                    @error('ketua_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="d-flex gap-2 justify-content-end">
                                    <a href="{{ route('admin.teams.index') }}" class="btn btn-outline-secondary">Batal</a>
                                    <button class="btn btn-primary">Simpan</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-7">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="fw-semibold">Anggota Team</div>
                                </div>

                                @php
                                    $selectedMembers = collect(old('member_ids', $team->users->pluck('id')->all()));
                                @endphp

                                <div class="row g-2 align-items-center">
                                    <div class="col-12 col-md-5">
                                        <label class="form-label small text-muted mb-1">Tersedia</label>
                                        <input type="text" class="form-control form-control-sm mb-2" id="availableSearch" placeholder="Cari...">
                                        <select class="form-select" multiple size="12" id="availableMembers"></select>
                                    </div>

                                    <div class="col-12 col-md-2 d-flex flex-md-column gap-2 justify-content-center align-items-stretch">
                                        <button type="button" class="btn btn-outline-secondary" id="btnAdd">&gt;</button>
                                        <button type="button" class="btn btn-outline-secondary" id="btnAddAll">&gt;&gt;</button>
                                        <button type="button" class="btn btn-outline-secondary" id="btnRemove">&lt;</button>
                                        <button type="button" class="btn btn-outline-secondary" id="btnRemoveAll">&lt;&lt;</button>
                                    </div>

                                    <div class="col-12 col-md-5">
                                        <label class="form-label small text-muted mb-1">Terpilih</label>
                                        <input type="text" class="form-control form-control-sm mb-2" id="selectedSearch" placeholder="Cari...">
                                        <select class="form-select @error('member_ids') is-invalid @enderror" multiple size="12" id="selectedMembers"></select>
                                        <div id="memberHiddenInputs" class="d-none"></div>
                                        @error('member_ids')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>

                                <div class="form-text mt-2">
                                    Klik anggota lalu gunakan tombol untuk memindahkan. Anda juga bisa double click.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const available = document.getElementById('availableMembers');
            const selected = document.getElementById('selectedMembers');
            const availableSearch = document.getElementById('availableSearch');
            const selectedSearch = document.getElementById('selectedSearch');
            const btnAdd = document.getElementById('btnAdd');
            const btnAddAll = document.getElementById('btnAddAll');
            const btnRemove = document.getElementById('btnRemove');
            const btnRemoveAll = document.getElementById('btnRemoveAll');
            const hiddenInputs = document.getElementById('memberHiddenInputs');
            const ketuaSelect = document.getElementById('ketuaSelect');

            if (!available || !selected) return;

            const users = @json($users->map(fn($u) => [
                'id' => $u->id,
                'text' => $u->name.' - '.$u->role.' - '.$u->email,
            ]));
            const selectedIds = new Set(@json($selectedMembers->values()));

            function optionEl(u) {
                const opt = document.createElement('option');
                opt.value = String(u.id);
                opt.text = u.text;
                return opt;
            }

            function currentKetuaId() {
                const v = ketuaSelect?.value;
                if (!v) return null;
                const n = Number(v);
                return Number.isFinite(n) ? n : null;
            }

            function rebuild() {
                const aFilter = String(availableSearch?.value || '').toLowerCase().trim();
                const sFilter = String(selectedSearch?.value || '').toLowerCase().trim();

                const ketuaId = currentKetuaId();
                if (ketuaId !== null) {
                    selectedIds.delete(ketuaId);
                    selectedIds.delete(String(ketuaId));
                }

                available.innerHTML = '';
                selected.innerHTML = '';

                for (const u of users) {
                    if (ketuaId !== null && (Number(u.id) === ketuaId || String(u.id) === String(ketuaId))) {
                        continue;
                    }
                    const isSelected = selectedIds.has(Number(u.id)) || selectedIds.has(String(u.id));
                    const txt = String(u.text || '').toLowerCase();

                    if (isSelected) {
                        if (!sFilter || txt.includes(sFilter)) {
                            selected.add(optionEl(u));
                        }
                    } else {
                        if (!aFilter || txt.includes(aFilter)) {
                            available.add(optionEl(u));
                        }
                    }
                }

                if (hiddenInputs) {
                    hiddenInputs.innerHTML = '';
                    for (const u of users) {
                        if (ketuaId !== null && (Number(u.id) === ketuaId || String(u.id) === String(ketuaId))) {
                            continue;
                        }
                        const isSelected = selectedIds.has(Number(u.id)) || selectedIds.has(String(u.id));
                        if (!isSelected) continue;
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'member_ids[]';
                        input.value = String(u.id);
                        hiddenInputs.appendChild(input);
                    }
                }
            }

            function move(fromSelect, toSelected) {
                const ids = Array.from(fromSelect.selectedOptions).map((o) => o.value);
                for (const id of ids) {
                    if (toSelected) {
                        selectedIds.add(Number(id));
                        selectedIds.add(String(id));
                    } else {
                        selectedIds.delete(Number(id));
                        selectedIds.delete(String(id));
                    }
                }
                rebuild();
            }

            function moveAll(toSelected) {
                for (const u of users) {
                    const id = u.id;
                    if (toSelected) {
                        selectedIds.add(Number(id));
                        selectedIds.add(String(id));
                    } else {
                        selectedIds.delete(Number(id));
                        selectedIds.delete(String(id));
                    }
                }
                rebuild();
            }

            availableSearch?.addEventListener('input', rebuild);
            selectedSearch?.addEventListener('input', rebuild);

            btnAdd?.addEventListener('click', () => move(available, true));
            btnRemove?.addEventListener('click', () => move(selected, false));
            btnAddAll?.addEventListener('click', () => moveAll(true));
            btnRemoveAll?.addEventListener('click', () => moveAll(false));

            available.addEventListener('dblclick', () => move(available, true));
            selected.addEventListener('dblclick', () => move(selected, false));

            ketuaSelect?.addEventListener('change', rebuild);

            rebuild();
        })();
    </script>
</x-app-layout>

<x-app-layout>
    @section('title', 'Mutasi Stok')

    <x-slot name="header">
        <h2 class="fw-semibold fs-4 text-dark m-0">Mutasi Stok</h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="row g-3">
                <div class="col-12 col-lg-7">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
                                <form method="GET" class="d-flex gap-2">
                                    <input type="text" name="q" class="form-control form-control-sm" value="{{ request('q') }}" placeholder="Cari nama item">
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">Cari</button>
                                </form>

                                <a href="{{ route('stok.mutasi.create') }}" class="btn btn-sm btn-secondary-brand">
                                    Tambah Perubahan Stok
                                </a>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-sm table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width:70px;">Gambar</th>
                                            <th>Item</th>
                                            <th class="text-end" style="width:110px;">Stok</th>
                                            <th style="width:120px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($items as $row)
                                            @php
                                                $thumbSrc = null;
                                                if (!empty($row->image_path)) {
                                                    $path = (string) $row->image_path;
                                                    if (preg_match('/^https?:\/\//i', $path)) {
                                                        $thumbSrc = $path;
                                                    } elseif (str_starts_with($path, '/')) {
                                                        $thumbSrc = $path;
                                                    } elseif (str_starts_with($path, 'assets_images/')) {
                                                        $thumbSrc = asset($path);
                                                    } else {
                                                        $thumbSrc = \Illuminate\Support\Facades\Storage::url($path);
                                                    }
                                                }
                                            @endphp

                                            <tr>
                                                <td>
                                                    @if ($thumbSrc)
                                                        <img src="{{ $thumbSrc }}" alt="{{ $row->nama }}" style="width:42px;height:42px;object-fit:cover;border-radius:10px;border:1px solid #e5e7eb;">
                                                    @else
                                                        <div class="text-muted" style="width:42px;height:42px;display:flex;align-items:center;justify-content:center;border-radius:10px;border:1px dashed #cbd5e1;">-</div>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="fw-semibold text-dark">{{ $row->nama }}</div>
                                                    <div class="text-muted" style="font-size: .8rem;">{{ $row->satuan ?? '-' }}</div>
                                                </td>
                                                <td class="text-end">{{ $row->stok }}</td>
                                                <td>
                                                    <a href="{{ route('stok.mutasi.create', ['item_id' => $row->id]) }}" class="btn btn-sm btn-outline-secondary">
                                                        Ubah
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">Belum ada item.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-2">
                                {{ $items->links() }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-5">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="fw-semibold text-dark">History Mutasi (50 terakhir)</div>
                                @if(auth()->user() && in_array(auth()->user()->role, ['admin', 'operator'], true))
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle d-inline-flex align-items-center gap-1" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="border:1px solid #ced4da;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                            Export
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('stok.export.excel') }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="16" y2="17"/><line x1="10" y1="9" x2="10" y2="9"/></svg>
                                                    Excel
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('stok.export.pdf') }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><path d="M9 15h6"/><path d="M9 18h6"/></svg>
                                                    PDF
                                                </a>
                                            </li>
                                            @if(auth()->user() && auth()->user()->role === 'admin')
                                                <li>
                                                    <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('stok.export.sql') }}">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5V19c0 1.66 4.03 3 9 3s9-1.34 9-3V5"/><path d="M3 12c0 1.66 4.03 3 9 3s9-1.34 9-3"/></svg>
                                                        SQL
                                                    </a>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                @endif
                            </div>

                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Waktu</th>
                                            <th>Item</th>
                                            <th class="text-end">Δ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($movements as $m)
                                            <tr>
                                                <td style="white-space: nowrap;">{{ optional($m->created_at)->format('d/m H:i') }}</td>
                                                <td>
                                                    <div class="fw-semibold">{{ $m->item?->nama }}</div>
                                                    <div class="text-muted" style="font-size:.8rem;">{{ $m->user?->name }}{{ $m->keterangan ? ' • '.$m->keterangan : '' }}</div>
                                                </td>
                                                <td class="text-end {{ $m->qty_delta >= 0 ? 'text-success' : 'text-danger' }}" style="white-space: nowrap;">
                                                    {{ $m->qty_delta >= 0 ? '+' : '' }}{{ $m->qty_delta }}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center text-muted">Belum ada mutasi.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>

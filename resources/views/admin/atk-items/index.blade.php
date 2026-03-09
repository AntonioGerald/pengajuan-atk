<x-app-layout>
    @section('title', 'Master Item ATK')

    <x-slot name="header">
        <h2 class="fw-semibold fs-4 text-dark m-0">Master Item ATK</h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
                        <form method="GET" class="d-flex gap-2">
                            <input type="text" name="q" class="form-control form-control-sm" value="{{ request('q') }}" placeholder="Cari nama/satuan">
                            <button type="submit" class="btn btn-sm btn-outline-secondary">Cari</button>
                        </form>
                        <a href="{{ route('admin.atk-items.create') }}" class="btn btn-sm btn-secondary-brand">Tambah Item</a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 70px;">Gambar</th>
                                    <th>Nama</th>
                                    <th style="width: 160px;">Satuan</th>
                                    <th class="text-end" style="width: 110px;">Stok</th>
                                    <th style="width: 110px;">Status</th>
                                    <th class="text-end" style="width: 120px;">Aksi</th>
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
                                        <td class="fw-semibold text-dark">{{ $row->nama }}</td>
                                        <td>{{ $row->satuan ?? '-' }}</td>
                                        <td class="text-end">{{ $row->stok }}</td>
                                        <td>
                                            @if($row->aktif)
                                                <span class="badge text-bg-success">Aktif</span>
                                            @else
                                                <span class="badge text-bg-secondary">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('admin.atk-items.edit', $row) }}" class="btn btn-sm btn-outline-secondary" title="Edit" aria-label="Edit">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                            </a>
                                            <form action="{{ route('admin.atk-items.destroy', $row) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus item ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus" aria-label="Hapus">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Belum ada item.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-2">
                {{ $items->links() }}
            </div>
        </div>
    </div>
</x-app-layout>

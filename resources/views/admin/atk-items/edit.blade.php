<x-app-layout>
    @section('title', 'Edit Item ATK')

    <x-slot name="header">
        <h2 class="fw-semibold fs-4 text-dark m-0">Edit Item ATK</h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.atk-items.update', $atkItem) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        @php
                            $currentImageSrc = null;
                            if (!empty($atkItem->image_path)) {
                                $path = (string) $atkItem->image_path;
                                if (preg_match('/^https?:\/\//i', $path)) {
                                    $currentImageSrc = $path;
                                } elseif (str_starts_with($path, '/')) {
                                    $currentImageSrc = $path;
                                } elseif (str_starts_with($path, 'assets_images/')) {
                                    $currentImageSrc = asset($path);
                                } else {
                                    $currentImageSrc = \Illuminate\Support\Facades\Storage::url($path);
                                }
                            }
                        @endphp

                        <div class="mb-3">
                            <label class="form-label">Gambar</label>
                            <div class="d-flex align-items-center gap-3">
                                <div>
                                    @if ($currentImageSrc)
                                        <img id="preview-image-edit" src="{{ $currentImageSrc }}" alt="{{ $atkItem->nama }}" style="width:72px;height:72px;object-fit:cover;border-radius:10px;border:1px solid #e5e7eb;">
                                    @else
                                        <img id="preview-image-edit" class="d-none" alt="Preview" style="width:72px;height:72px;object-fit:cover;border-radius:10px;border:1px solid #e5e7eb;">
                                        <div class="text-muted" id="no-image-text">Belum ada gambar</div>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror" onchange="document.getElementById('preview-image-edit').src = window.URL.createObjectURL(this.files[0]); document.getElementById('preview-image-edit').classList.remove('d-none'); var el=document.getElementById('no-image-text'); if(el){ el.remove(); }">
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Format: JPG/PNG. Maks 2MB.</div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $atkItem->nama) }}" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Satuan</label>
                            <input type="text" name="satuan" class="form-control @error('satuan') is-invalid @enderror" value="{{ old('satuan', $atkItem->satuan) }}" placeholder="Contoh: pcs">
                            @error('satuan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" value="1" id="aktif" name="aktif" {{ old('aktif', $atkItem->aktif) ? 'checked' : '' }}>
                            <label class="form-check-label" for="aktif">Aktif</label>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.atk-items.index') }}" class="btn btn-outline-secondary">Kembali</a>
                            <button type="submit" class="btn btn-secondary-brand">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

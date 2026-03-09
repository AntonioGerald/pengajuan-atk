<x-app-layout>
    @section('title', 'Tambah Item ATK')

    <x-slot name="header">
        <h2 class="fw-semibold fs-4 text-dark m-0">Tambah Item ATK</h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.atk-items.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Satuan</label>
                            <input type="text" name="satuan" class="form-control @error('satuan') is-invalid @enderror" value="{{ old('satuan') }}" placeholder="Contoh: pcs">
                            @error('satuan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" value="1" id="aktif" name="aktif" {{ old('aktif', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="aktif">Aktif</label>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Gambar (opsional)</label>
                            <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror" onchange="document.getElementById('preview-image-create').src = window.URL.createObjectURL(this.files[0]); document.getElementById('preview-image-create').classList.remove('d-none');">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <img id="preview-image-create" class="d-none mt-2" style="width:72px;height:72px;object-fit:cover;border-radius:10px;border:1px solid #e5e7eb;" alt="Preview">
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.atk-items.index') }}" class="btn btn-outline-secondary">Kembali</a>
                            <button type="submit" class="btn btn-secondary-brand">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

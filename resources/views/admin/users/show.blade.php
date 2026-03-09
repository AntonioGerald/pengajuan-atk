<x-app-layout>
    @section('title', 'Admin - Detail User')

    <x-slot name="header">
        <h2 class="fw-semibold fs-4 text-dark m-0">Detail User</h2>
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
                            <div class="fw-semibold">{{ $user->name }}</div>
                            <div class="text-muted small">{{ $user->email }}</div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                        </div>
                    </div>

                    <hr>

                    <div class="row g-2">
                        <div class="col-md-4">
                            <div class="text-muted small">NIP</div>
                            <div>{{ $user->nip ?: '-' }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small">Role</div>
                            <div>{{ $user->role }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small">Team</div>
                            <div>{{ $user->team?->nama ?: '-' }}</div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

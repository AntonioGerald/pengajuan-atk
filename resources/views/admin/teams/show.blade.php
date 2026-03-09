<x-app-layout>
    @section('title', 'Admin - Detail Team')

    <x-slot name="header">
        <h2 class="fw-semibold fs-4 text-dark m-0">Detail Team</h2>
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
                            <div class="fw-semibold">{{ $team->nama }}</div>
                            <div class="text-muted small">Ketua: {{ $team->ketua?->name ?: '-' }}</div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.teams.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
                            <a href="{{ route('admin.teams.edit', $team) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                        </div>
                    </div>

                    <hr>

                    <div class="fw-semibold mb-2">Anggota</div>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($team->users as $u)
                                    <tr>
                                        <td>{{ $u->name }}</td>
                                        <td>{{ $u->email }}</td>
                                        <td>{{ $u->role }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">Belum ada anggota.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

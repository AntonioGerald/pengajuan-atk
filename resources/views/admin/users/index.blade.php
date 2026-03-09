<x-app-layout>
    @section('title', 'Admin - Users')

    <x-slot name="header">
        <h2 class="fw-semibold fs-4 text-dark m-0">Users</h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <form method="GET" class="d-flex gap-2">
                            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama/email/nip">
                            <select name="role" class="form-select form-select-sm" style="width: 180px;">
                                @php $role = request('role', 'all'); @endphp
                                <option value="all" {{ $role === 'all' ? 'selected' : '' }}>Semua Role</option>
                                <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="operator" {{ $role === 'operator' ? 'selected' : '' }}>Operator</option>
                                <option value="kepala" {{ $role === 'kepala' ? 'selected' : '' }}>Kepala</option>
                                <option value="ketua" {{ $role === 'ketua' ? 'selected' : '' }}>Ketua</option>
                                <option value="user" {{ $role === 'user' ? 'selected' : '' }}>User</option>
                            </select>
                            <button class="btn btn-sm btn-outline-secondary" type="submit">Filter</button>
                        </form>

                        <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-primary">Tambah</a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>NIP</th>
                                    <th>Role</th>
                                    <th>Team</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $row)
                                    <tr>
                                        <td>{{ $row->name }}</td>
                                        <td>{{ $row->email }}</td>
                                        <td>{{ $row->nip ?: '-' }}</td>
                                        <td>{{ $row->role }}</td>
                                        <td>{{ $row->team?->nama ?: '-' }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('admin.users.show', $row) }}" class="btn btn-sm btn-outline-secondary" title="Detail">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
                                                    <circle cx="12" cy="12" r="3"/>
                                                </svg>
                                            </a>
                                            <a href="{{ route('admin.users.edit', $row) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M12 20h9"/>
                                                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                                                </svg>
                                            </a>
                                            <form method="POST" action="{{ route('admin.users.destroy', $row) }}" class="d-inline" onsubmit="return confirm('Hapus user ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M3 6h18"/>
                                                        <path d="M8 6V4h8v2"/>
                                                        <path d="M19 6l-1 14H6L5 6"/>
                                                        <path d="M10 11v6"/>
                                                        <path d="M14 11v6"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Belum ada user.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-2">
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

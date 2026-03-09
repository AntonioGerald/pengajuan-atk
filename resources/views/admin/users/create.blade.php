<x-app-layout>
    @section('title', 'Admin - Tambah User')

    <x-slot name="header">
        <h2 class="fw-semibold fs-4 text-dark m-0">Tambah User</h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.users.store') }}" class="row g-3">
                        @csrf

                        <div class="col-md-6">
                            <label class="form-label">Nama</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">NIP</label>
                            <input type="text" name="nip" value="{{ old('nip') }}" class="form-control @error('nip') is-invalid @enderror">
                            @error('nip')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                                <option value="admin" {{ old('role')==='admin'?'selected':'' }}>admin</option>
                                <option value="operator" {{ old('role')==='operator'?'selected':'' }}>operator</option>
                                <option value="kepala" {{ old('role')==='kepala'?'selected':'' }}>kepala</option>
                                <option value="ketua" {{ old('role')==='ketua'?'selected':'' }}>ketua</option>
                                <option value="user" {{ old('role','user')==='user'?'selected':'' }}>user</option>
                            </select>
                            @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Team</label>
                            <select name="team_id" class="form-select @error('team_id') is-invalid @enderror">
                                <option value="">-</option>
                                @foreach($teams as $team)
                                    <option value="{{ $team->id }}" {{ old('team_id')==$team->id?'selected':'' }}>{{ $team->nama }}</option>
                                @endforeach
                            </select>
                            @error('team_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>

                        <div class="col-12 d-flex gap-2 justify-content-end">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Batal</a>
                            <button class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

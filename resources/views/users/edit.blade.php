
@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')
    <div class="container-fluid py-4">
        <div class="mb-4">
            <h3 class="mb-1">Edit Pengguna</h3>
            <p class="text-muted mb-0">
                Perbarui informasi akun pengguna koperasi.
            </p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Data belum dapat diperbarui.</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form action="{{ route('users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Nama Pengguna</label>
                            <input type="text" id="name" name="name"
                                class="form-control"
                                value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email"
                                class="form-control"
                                value="{{ old('email', $user->email) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="form-label">
                                Password Baru
                            </label>
                            <input type="password" id="password" name="password"
                                class="form-control">
                            <small class="text-muted">
                                Kosongkan jika password tidak ingin diubah.
                            </small>
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">
                                Konfirmasi Password Baru
                            </label>
                            <input type="password" id="password_confirmation"
                                name="password_confirmation"
                                class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label for="role" class="form-label">Role Pengguna</label>
                            <select id="role" name="role" class="form-select" required>
                                <option value="anggota"
                                    {{ old('role', $user->role) == 'anggota' ? 'selected' : '' }}>
                                    Anggota
                                </option>
                                <option value="admin"
                                    {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                                    Admin
                                </option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="is_active" class="form-label">Status</label>
                            <select id="is_active" name="is_active"
                                class="form-select" required>
                                <option value="1"
                                    {{ (string) old('is_active', $user->is_active) === '1' ? 'selected' : '' }}>
                                    Aktif
                                </option>
                                <option value="0"
                                    {{ (string) old('is_active', $user->is_active) === '0' ? 'selected' : '' }}>
                                    Nonaktif
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            Perbarui Pengguna
                        </button>

                        <a href="{{ route('users.index') }}"
                            class="btn btn-outline-secondary">
                            Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

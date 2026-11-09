
@extends('layouts.app')

@section('title', 'Detail Pengguna')

@section('content')
    <div class="container-fluid py-4">
        <div class="mb-4">
            <h3 class="mb-1">Detail Pengguna</h3>
            <p class="text-muted mb-0">
                Informasi lengkap akun pengguna koperasi.
            </p>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Informasi Pengguna</h5>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <tbody>
                            <tr>
                                <th class="table-light" style="width: 30%;">ID</th>
                                <td>{{ $user->id }}</td>
                            </tr>
                            <tr>
                                <th class="table-light">Nama</th>
                                <td>{{ $user->name }}</td>
                            </tr>
                            <tr>
                                <th class="table-light">Email</th>
                                <td>{{ $user->email }}</td>
                            </tr>
                            <tr>
                                <th class="table-light">Role</th>
                                <td>
                                    @if ($user->role === 'admin')
                                        <span class="badge text-bg-primary">Admin</span>
                                    @else
                                        <span class="badge text-bg-info">Anggota</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="table-light">Status</th>
                                <td>
                                    @if ($user->is_active)
                                        <span class="badge text-bg-success">Aktif</span>
                                    @else
                                        <span class="badge text-bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="table-light">Tanggal Dibuat</th>
                                <td>
                                    {{ $user->created_at?->format('d-m-Y H:i') ?? '-' }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <a href="{{ route('users.edit', $user->id) }}"
                        class="btn btn-warning">
                        Edit Pengguna
                    </a>

                    <a href="{{ route('users.index') }}"
                        class="btn btn-outline-secondary">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

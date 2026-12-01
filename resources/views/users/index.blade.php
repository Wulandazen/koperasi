@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen User')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">
                <i class="fas fa-users-cog text-primary mr-2"></i>
                Manajemen User
            </h3>
            <p class="text-muted mb-0">
                Kelola akun pengguna KoperasiKu.
            </p>
        </div>

        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-1"></i> Tambah User
        </a>
    </div>

    {{-- PESAN SUKSES --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- PESAN ERROR --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- VALIDASI --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Data belum dapat diproses.</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- DAFTAR PENGGUNA --}}
    <div class="card card-outline card-primary shadow-sm">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-list mr-1"></i>
                Daftar Pengguna
            </h3>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="thead-light">
                    <tr>
                        <th width="50">No.</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th width="220">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                {{ $users->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ $user->name }}
                            </td>

                            <td>
                                {{ $user->email }}
                            </td>

                            <td>
                                @if ($user->role === 'admin')
                                    <span class="badge badge-danger">
                                        Admin
                                    </span>
                                @elseif ($user->role === 'pengurus')
                                    <span class="badge badge-primary">
                                        Pengurus
                                    </span>
                                @else
                                    <span class="badge badge-info">
                                        User
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if ($user->is_active)
                                    <span class="badge badge-success">
                                        Aktif
                                    </span>
                                @else
                                    <span class="badge badge-secondary">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex flex-wrap">

                                    <a
                                        href="{{ route('users.show', $user->id) }}"
                                        class="btn btn-info btn-sm mr-1 mb-1"
                                    >
                                        <i class="fas fa-eye"></i> Detail
                                    </a>

                                    <a
                                        href="{{ route('users.edit', $user->id) }}"
                                        class="btn btn-warning btn-sm mr-1 mb-1"
                                    >
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                    @if ($user->id !== auth()->id())
                                        <form
                                            action="{{ route('users.destroy', $user->id) }}"
                                            method="POST"
                                            class="d-inline mb-1"
                                            onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-danger btn-sm"
                                            >
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="fas fa-users fa-2x text-muted mb-2"></i>
                                <p class="mb-0">Belum ada data pengguna.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

            {{-- PAGINATION --}}
            <div class="d-flex justify-content-end mt-3">
                {{ $users->links() }}
            </div>

        </div>
    </div>

</div>

@endsection

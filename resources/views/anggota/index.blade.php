@extends('layouts.app')

@section('title', 'Data Anggota')

@section('content')

@php
    $user = auth()->user();
    $isPengelola = $user->hasAnyRole(['admin', 'pengurus']);
@endphp

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="mb-1">Data Anggota</h3>
            <p class="text-muted mb-0">
                Kelola data anggota koperasi simpan pinjam.
            </p>
        </div>

        @if ($isPengelola)
            <a href="{{ route('anggotas.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i> Tambah Anggota
            </a>
        @endif
    </div>

    {{-- PESAN SUKSES --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- PESAN ERROR --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}

            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- PESAN VALIDASI --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Data belum dapat disimpan.</strong>
            Periksa kembali kolom yang ditandai pada formulir.
        </div>
    @endif

    {{-- TABEL ANGGOTA --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            {{-- PENCARIAN --}}
            <form method="GET"
                  action="{{ route('anggotas.index') }}"
                  class="row mb-3">

                <div class="col-md-6 mb-2">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari nomor anggota, NIK, nama, atau HP..."
                        value="{{ $keyword }}"
                    >
                </div>

                <div class="col-auto mb-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search mr-1"></i> Cari
                    </button>

                    <a href="{{ route('anggotas.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </form>

            {{-- TABEL DATA --}}
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">

                    <thead class="table-primary">
                        <tr>
                            <th>No.</th>
                            <th>No. Anggota</th>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
                            <th>No. HP</th>
                            <th>Tanggal Bergabung</th>
                            <th>Status</th>

                            @if ($isPengelola)
                                <th style="min-width: 190px;">Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($anggota as $item)
                            <tr>
                                <td>
                                    {{ $anggota->firstItem() + $loop->index }}
                                </td>

                                <td>{{ $item->no_anggota }}</td>
                                <td>{{ $item->nik }}</td>
                                <td>{{ $item->nama }}</td>

                                <td>
                                    {{ $item->jenis_kelamin === 'L'
                                        ? 'Laki-laki'
                                        : 'Perempuan' }}
                                </td>

                                <td>{{ $item->no_hp }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($item->tanggal_bergabung)->format('d-m-Y') }}
                                </td>

                                <td>
                                    @if ($item->status === 'aktif')
                                        <span class="badge badge-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge badge-secondary">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                @if ($isPengelola)
                                    <td>
                                        <div class="d-flex flex-wrap">

                                            <a
                                                href="{{ route('anggotas.show', $item) }}"
                                                class="btn btn-sm btn-info text-white mr-1 mb-1"
                                            >
                                                <i class="fas fa-eye"></i> Detail
                                            </a>

                                            <a
                                                href="{{ route('anggotas.edit', $item) }}"
                                                class="btn btn-sm btn-warning mr-1 mb-1"
                                            >
                                                <i class="fas fa-edit"></i> Edit
                                            </a>

                                            <form
                                                action="{{ route('anggotas.destroy', $item) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus anggota ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-danger mb-1"
                                                >
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                @endif
                            </tr>

                        @empty
                            <tr>
                                <td colspan="{{ $isPengelola ? 9 : 8 }}"
                                    class="text-center py-4">
                                    Data anggota belum tersedia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">

                <small class="text-muted mb-2">
                    Menampilkan
                    {{ $anggota->firstItem() ?? 0 }}–{{ $anggota->lastItem() ?? 0 }}
                    dari {{ $anggota->total() }} anggota
                </small>

                {{ $anggota->links() }}

            </div>

        </div>
    </div>
</div>

@endsection

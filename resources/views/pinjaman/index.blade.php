@extends('layouts.app')

@section('title', 'Data Pinjaman')

@section('content')

@php
    $user = auth()->user();
    $isPengelola = $user->hasAnyRole(['admin', 'pengurus']);
@endphp

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">
                <i class="fas fa-hand-holding-usd text-primary mr-2"></i>
                Data Pinjaman
            </h3>
            <p class="text-muted mb-0">
                Kelola pengajuan, persetujuan, pencairan, dan pelunasan pinjaman anggota.
            </p>
        </div>

        @if ($isPengelola)
            <a href="{{ route('pinjaman.create') }}" class="btn btn-primary mt-2">
                <i class="fas fa-plus mr-1"></i>
                Tambah Pinjaman
            </a>
        @endif
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ session('error') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>
                <i class="fas fa-exclamation-triangle mr-1"></i>
                Terjadi kesalahan:
            </strong>

            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="row">

        <div class="col-md-4 mb-3">
            <div class="card border-left-primary shadow-sm">
                <div class="card-body">
                    <div class="text-muted text-uppercase small">
                        Total Data Pinjaman
                    </div>

                    <h4 class="font-weight-bold mb-0">
                        {{ $pinjamans->total() }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card border-left-warning shadow-sm">
                <div class="card-body">
                    <div class="text-muted text-uppercase small">
                        Filter Status
                    </div>

                    <h5 class="font-weight-bold mb-0">
                        {{ $status ? ucfirst($status) : 'Semua Status' }}
                    </h5>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card border-left-info shadow-sm">
                <div class="card-body">
                    <div class="text-muted text-uppercase small">
                        Hasil Pencarian
                    </div>

                    <h4 class="font-weight-bold mb-0">
                        {{ $pinjamans->count() }}
                    </h4>

                    <small class="text-muted">Data pada halaman ini</small>
                </div>
            </div>
        </div>

    </div>

    {{-- PENCARIAN DAN FILTER --}}
    <div class="card shadow-sm mb-4">

        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-filter mr-2"></i>
                Pencarian dan Filter
            </h5>
        </div>

        <div class="card-body">

            <form action="{{ route('pinjaman.index') }}" method="GET">

                <div class="row">

                    <div class="col-md-5 mb-3">
                        <label for="search">Cari Pinjaman</label>

                        <input
                            type="text"
                            name="search"
                            id="search"
                            class="form-control"
                            placeholder="Kode pinjaman atau nama anggota..."
                            value="{{ $search }}"
                        >
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="status">Filter Status</label>

                        <select name="status" id="status" class="form-control">

                            <option value="">Semua Status</option>

                            <option value="diajukan" {{ $status == 'diajukan' ? 'selected' : '' }}>
                                Diajukan
                            </option>

                            <option value="disetujui" {{ $status == 'disetujui' ? 'selected' : '' }}>
                                Disetujui
                            </option>

                            <option value="ditolak" {{ $status == 'ditolak' ? 'selected' : '' }}>
                                Ditolak
                            </option>

                            <option value="berjalan" {{ $status == 'berjalan' ? 'selected' : '' }}>
                                Berjalan
                            </option>

                            <option value="lunas" {{ $status == 'lunas' ? 'selected' : '' }}>
                                Lunas
                            </option>

                        </select>
                    </div>

                    <div class="col-md-3 mb-3 d-flex align-items-end">

                        <button type="submit" class="btn btn-primary mr-2">
                            <i class="fas fa-search mr-1"></i>
                            Cari
                        </button>

                        <a href="{{ route('pinjaman.index') }}" class="btn btn-secondary">
                            <i class="fas fa-sync-alt mr-1"></i>
                            Reset
                        </a>

                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- TABEL PINJAMAN --}}
    <div class="card shadow-sm">

        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-money-bill-wave mr-2"></i>
                Daftar Pinjaman
            </h5>
        </div>

        <div class="card-body table-responsive p-0">

            <table class="table table-hover table-bordered mb-0">

                <thead class="thead-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Kode Pinjaman</th>
                        <th>Nama Anggota</th>
                        <th>Nominal Pengajuan</th>
                        <th>Jumlah Disetujui</th>
                        <th>Tenor</th>
                        <th>Bunga</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                        <th width="130">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($pinjamans as $item)

                        <tr>

                            <td class="text-center">
                                {{ $pinjamans->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <strong>{{ $item->kode_pinjaman }}</strong>
                            </td>

                            <td>
                                {{ $item->anggota->nama ?? '-' }}
                            </td>

                            <td>
                                Rp {{ number_format($item->nominal_pinjaman, 0, ',', '.') }}
                            </td>

                            <td>
                                @if ($item->jumlah_disetujui !== null)
                                    <span class="text-success font-weight-bold">
                                        Rp {{ number_format($item->jumlah_disetujui, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td>
                                {{ $item->tenor_bulan }} Bulan
                            </td>

                            <td>
                                {{ $item->bunga_persen }}%
                            </td>

                            <td>
                                {{ $item->tanggal_pengajuan
                                    ? \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            {{-- STATUS --}}
                            <td>

                                @switch($item->status)

                                    @case('diajukan')
                                        <span class="badge badge-warning">
                                            <i class="fas fa-clock mr-1"></i>
                                            Diajukan
                                        </span>
                                        @break

                                    @case('disetujui')
                                        <span class="badge badge-info">
                                            <i class="fas fa-check mr-1"></i>
                                            Menunggu Pencairan
                                        </span>
                                        @break

                                    @case('ditolak')
                                        <span class="badge badge-danger">
                                            <i class="fas fa-times mr-1"></i>
                                            Ditolak
                                        </span>
                                        @break

                                    @case('berjalan')
                                        <span class="badge badge-primary">
                                            <i class="fas fa-spinner mr-1"></i>
                                            Berjalan
                                        </span>
                                        @break

                                    @case('lunas')
                                        <span class="badge badge-success">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Lunas
                                        </span>
                                        @break

                                    @default
                                        <span class="badge badge-secondary">
                                            Tidak Diketahui
                                        </span>

                                @endswitch

                            </td>

                            {{-- AKSI --}}
                            <td class="text-nowrap">

                                {{-- DETAIL UNTUK SEMUA ROLE YANG BERHAK --}}
                                <a
                                    href="{{ route('pinjaman.show', $item->id) }}"
                                    class="btn btn-info btn-sm"
                                    title="Detail"
                                >
                                    <i class="fas fa-eye"></i>
                                </a>

                                {{-- EDIT DAN HAPUS KHUSUS ADMIN DAN PENGURUS --}}
                                @if ($isPengelola && $item->isDiajukan())

                                    <a
                                        href="{{ route('pinjaman.edit', $item->id) }}"
                                        class="btn btn-warning btn-sm"
                                        title="Edit"
                                    >
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form
                                        action="{{ route('pinjaman.destroy', $item->id) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus pinjaman ini?')"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm"
                                            title="Hapus"
                                        >
                                            <i class="fas fa-trash"></i>
                                        </button>

                                    </form>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10" class="text-center py-5">

                                <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>

                                <p class="text-muted mb-0">
                                    Data pinjaman tidak ditemukan.
                                </p>

                                @if ($isPengelola)
                                    <a
                                        href="{{ route('pinjaman.create') }}"
                                        class="btn btn-primary btn-sm mt-3"
                                    >
                                        <i class="fas fa-plus mr-1"></i>
                                        Tambah Pinjaman
                                    </a>
                                @endif

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- FOOTER DAN PAGINATION --}}
        <div class="card-footer clearfix">

            <div class="float-left text-muted mt-2">
                Menampilkan
                {{ $pinjamans->firstItem() ?? 0 }}
                sampai
                {{ $pinjamans->lastItem() ?? 0 }}
                dari
                {{ $pinjamans->total() }}
                data pinjaman.
            </div>

            <div class="float-right">
                {{ $pinjamans->links() }}
            </div>

        </div>

    </div>

</div>

@endsection

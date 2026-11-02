
@extends('layouts.app')

@section('title', 'Data Pinjaman')

@section('content')

<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Data Pinjaman</h3>
            <p class="text-muted">
                Kelola data pinjaman anggota koperasi.
            </p>
        </div>

        <a href="{{ route('pinjaman.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Pinjaman
        </a>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Pencarian dan Filter --}}
    <div class="card">
        <div class="card-body">
            <form action="{{ route('pinjaman.index') }}" method="GET">
                <div class="row">

                    <div class="col-md-5 mb-2">
                        <label>Cari Pinjaman</label>
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Cari kode atau nama anggota..."
                               value="{{ $search }}">
                    </div>

                    <div class="col-md-4 mb-2">
                        <label>Filter Status</label>
                        <select name="status" class="form-control">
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

                    <div class="col-md-3 mb-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary mr-2">
                            <i class="fas fa-search"></i> Cari
                        </button>

                        <a href="{{ route('pinjaman.index') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Pinjaman --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-money-bill-wave mr-2"></i>
                Daftar Pinjaman
            </h3>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Pinjaman</th>
                        <th>Nama Anggota</th>
                        <th>Nominal</th>
                        <th>Tenor</th>
                        <th>Bunga</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pinjamans as $item)
                        <tr>
                            <td>{{ $pinjamans->firstItem() + $loop->index }}</td>

                            <td>{{ $item->kode_pinjaman }}</td>

                            <td>{{ $item->anggota->nama ?? '-' }}</td>

                            <td>
                                Rp {{ number_format($item->nominal_pinjaman, 0, ',', '.') }}
                            </td>

                            <td>{{ $item->tenor_bulan }} Bulan</td>

                            <td>{{ $item->bunga_persen }}%</td>

                            <td>
                                {{ $item->tanggal_pengajuan
                                    ? \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            {{-- Status --}}
                            <td>
                                @if ($item->status == 'diajukan')
                                    <span class="badge badge-warning">Diajukan</span>
                                @elseif ($item->status == 'disetujui')
                                    <span class="badge badge-info">Menunggu Pencairan</span>
                                @elseif ($item->status == 'ditolak')
                                    <span class="badge badge-danger">Ditolak</span>
                                @elseif ($item->status == 'berjalan')
                                    <span class="badge badge-primary">Berjalan</span>
                                @elseif ($item->status == 'lunas')
                                    <span class="badge badge-success">Lunas</span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td>
                                {{-- Detail --}}
                                <a href="{{ route('pinjaman.show', $item->id) }}"
                                   class="btn btn-info btn-sm"
                                   title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>

                                @if ($item->status == 'diajukan')

                                    {{-- Edit --}}
                                    <a href="{{ route('pinjaman.edit', $item->id) }}"
                                       class="btn btn-warning btn-sm"
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    {{-- Hapus --}}
                                    <form action="{{ route('pinjaman.destroy', $item->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus data pinjaman ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>

                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                Data pinjaman tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="card-footer clearfix">
            <div class="float-left text-muted">
                Menampilkan {{ $pinjamans->firstItem() ?? 0 }}
                sampai {{ $pinjamans->lastItem() ?? 0 }}
                dari {{ $pinjamans->total() }} data
            </div>

            <div class="float-right">
                {{ $pinjamans->links() }}
            </div>
        </div>
    </div>

</div>

@endsection

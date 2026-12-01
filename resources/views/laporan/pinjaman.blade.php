@extends('layouts.app')

@section('title', 'Laporan Pinjaman')

@section('content')
<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-1">
                <i class="fas fa-file-invoice-dollar text-primary mr-2"></i>
                Laporan Pinjaman
            </h3>
            <p class="text-muted mb-0">
                Laporan data pengajuan dan persetujuan pinjaman.
            </p>
        </div>

        <div class="mt-2 mt-md-0">

            {{-- CETAK PDF --}}
            <a href="{{ route('laporan.pinjaman.pdf', request()->query()) }}"
               class="btn btn-danger mr-1"
               target="_blank">
                <i class="fas fa-file-pdf mr-1"></i>
                Cetak PDF
            </a>

            {{-- EXPORT EXCEL --}}
            <a href="{{ route('laporan.pinjaman.export', request()->query()) }}"
               class="btn btn-success">
                <i class="fas fa-file-excel mr-1"></i>
                Export Excel
            </a>

        </div>
    </div>


    {{-- FILTER --}}
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-filter mr-1"></i>
                Filter Laporan
            </h3>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('laporan.pinjaman') }}">
                <div class="row">

                    <div class="col-md-3">
                        <label>Dari Tanggal</label>
                        <input type="date"
                               name="dari"
                               class="form-control"
                               value="{{ request('dari') }}">
                    </div>

                    <div class="col-md-3">
                        <label>Sampai Tanggal</label>
                        <input type="date"
                               name="sampai"
                               class="form-control"
                               value="{{ request('sampai') }}">
                    </div>

                    <div class="col-md-3">
                        <label>Status Pinjaman</label>
                        <select name="status" class="form-control">
                            <option value="">Semua Status</option>

                            @foreach (['diajukan', 'disetujui', 'ditolak', 'berjalan', 'lunas'] as $status)
                                <option value="{{ $status }}"
                                    {{ request('status') == $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary mr-2">
                            <i class="fas fa-search mr-1"></i>
                            Tampilkan
                        </button>

                        <a href="{{ route('laporan.pinjaman') }}"
                           class="btn btn-secondary">
                            <i class="fas fa-sync-alt mr-1"></i>
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>


    {{-- RINGKASAN --}}
    <div class="row">

        <div class="col-md-4">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $rekap['jumlah'] ?? 0 }}</h3>
                    <p>Total Data Pinjaman</p>
                </div>
                <div class="icon">
                    <i class="fas fa-file-alt"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>
                        Rp {{ number_format($rekap['pengajuan'] ?? 0, 0, ',', '.') }}
                    </h3>
                    <p>Total Nominal Pengajuan</p>
                </div>
                <div class="icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>
                        Rp {{ number_format($rekap['disetujui'] ?? 0, 0, ',', '.') }}
                    </h3>
                    <p>Total Nominal Disetujui</p>
                </div>
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>

    </div>


    {{-- TABEL --}}
    <div class="card">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-table mr-1"></i>
                Data Laporan Pinjaman
            </h3>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped table-hover">

                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Pinjaman</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Nama Anggota</th>
                        <th>Nominal Pengajuan</th>
                        <th>Nominal Disetujui</th>
                        <th>Tenor</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($pinjamans as $pinjaman)

                        <tr>
                            <td>
                                {{ $loop->iteration + ($pinjamans->firstItem() - 1) }}
                            </td>

                            <td>{{ $pinjaman->kode_pinjaman }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($pinjaman->tanggal_pengajuan)->format('d-m-Y') }}
                            </td>

                            <td>
                                {{ $pinjaman->anggota->nama ?? '-' }}
                            </td>

                            <td>
                                Rp {{ number_format($pinjaman->nominal_pinjaman, 0, ',', '.') }}
                            </td>

                            <td>
                                Rp {{ number_format($pinjaman->jumlah_disetujui ?? 0, 0, ',', '.') }}
                            </td>

                            <td>{{ $pinjaman->tenor_bulan }} Bulan</td>

                            <td>
                                <span class="badge badge-info">
                                    {{ ucfirst($pinjaman->status) }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                Tidak ada data pinjaman.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="card-footer clearfix">
            {{ $pinjamans->withQueryString()->links() }}
        </div>

    </div>

</div>
@endsection

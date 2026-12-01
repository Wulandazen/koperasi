@extends('layouts.app')

@section('title', 'Laporan Simpanan')

@section('content')
<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-1">
                <i class="fas fa-piggy-bank text-primary mr-2"></i>
                Laporan Simpanan
            </h3>
            <p class="text-muted mb-0">
                Laporan transaksi simpanan anggota KoperasiKu.
            </p>
        </div>

        <div>
            <a href="{{ route('laporan.simpanan.pdf', request()->query()) }}"
               class="btn btn-danger mr-1"
               target="_blank">
                <i class="fas fa-file-pdf mr-1"></i> Cetak PDF
            </a>

            <a href="{{ route('laporan.simpanan.export', request()->query()) }}"
               class="btn btn-success">
                <i class="fas fa-file-excel mr-1"></i> Export Excel
            </a>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-filter mr-1"></i> Filter Laporan
            </h3>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('laporan.simpanan') }}">
                <div class="row">

                    <div class="col-md-3">
                        <label>Dari Tanggal</label>
                        <input type="date" name="dari"
                               class="form-control"
                               value="{{ request('dari') }}">
                    </div>

                    <div class="col-md-3">
                        <label>Sampai Tanggal</label>
                        <input type="date" name="sampai"
                               class="form-control"
                               value="{{ request('sampai') }}">
                    </div>

                    <div class="col-md-3">
                        <label>Jenis Simpanan</label>
                        <select name="jenis" class="form-control">
                            <option value="">Semua Jenis</option>
                            @foreach (['pokok', 'wajib', 'sukarela'] as $jenis)
                                <option value="{{ $jenis }}"
                                    {{ request('jenis') == $jenis ? 'selected' : '' }}>
                                    {{ ucfirst($jenis) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="">Semua Status</option>
                            @foreach (['menunggu', 'terverifikasi', 'ditolak', 'dibatalkan'] as $status)
                                <option value="{{ $status }}"
                                    {{ request('status') == $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary mr-2">
                        <i class="fas fa-search mr-1"></i> Tampilkan
                    </button>

                    <a href="{{ route('laporan.simpanan') }}"
                       class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="row">

        <div class="col-md-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $rekap['jumlah'] ?? 0 }}</h3>
                    <p>Total Transaksi Simpanan</p>
                </div>
                <div class="icon">
                    <i class="fas fa-list-alt"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>
                        Rp {{ number_format($rekap['nominal'] ?? 0, 0, ',', '.') }}
                    </h3>
                    <p>Total Simpanan Terverifikasi</p>
                </div>
                <div class="icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-table mr-1"></i> Data Laporan Simpanan
            </h3>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Transaksi</th>
                        <th>Tanggal Transaksi</th>
                        <th>Nama Anggota</th>
                        <th>Jenis Simpanan</th>
                        <th>Nominal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($simpanans as $simpanan)
                        <tr>
                            <td>{{ $loop->iteration + ($simpanans->firstItem() - 1) }}</td>
                            <td>{{ $simpanan->kode_transaksi }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($simpanan->tanggal_transaksi)->format('d-m-Y') }}
                            </td>
                            <td>{{ $simpanan->anggota->nama ?? '-' }}</td>
                            <td>{{ ucfirst($simpanan->jenis) }}</td>
                            <td>
                                Rp {{ number_format($simpanan->nominal, 0, ',', '.') }}
                            </td>
                            <td>
                                @php
                                    $warna = [
                                        'menunggu' => 'warning',
                                        'terverifikasi' => 'success',
                                        'ditolak' => 'danger',
                                        'dibatalkan' => 'secondary',
                                    ];
                                @endphp

                                <span class="badge badge-{{ $warna[$simpanan->status] ?? 'info' }}">
                                    {{ ucfirst($simpanan->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                Tidak ada data simpanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer clearfix">
            {{ $simpanans->withQueryString()->links() }}
        </div>
    </div>

</div>
@endsection

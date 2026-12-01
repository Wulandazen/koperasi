@extends('layouts.app')

@section('title', 'Laporan Angsuran')

@section('content')
<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-1">
                <i class="fas fa-money-check-alt text-primary mr-2"></i>
                Laporan Angsuran
            </h3>
            <p class="text-muted mb-0">
                Laporan pembayaran angsuran pinjaman anggota.
            </p>
        </div>

        {{-- TOMBOL CETAK PDF DAN EXPORT EXCEL --}}
        <div>
            <a href="{{ route('laporan.angsuran.pdf', request()->query()) }}"
               class="btn btn-danger mr-1"
               target="_blank">
                <i class="fas fa-file-pdf mr-1"></i> Cetak PDF
            </a>

            <a href="{{ route('laporan.angsuran.export', request()->query()) }}"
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
            <form method="GET" action="{{ route('laporan.angsuran') }}">
                <div class="row">

                    <div class="col-md-4">
                        <label>Dari Tanggal</label>
                        <input type="date"
                               name="dari"
                               class="form-control"
                               value="{{ request('dari') }}">
                    </div>

                    <div class="col-md-4">
                        <label>Sampai Tanggal</label>
                        <input type="date"
                               name="sampai"
                               class="form-control"
                               value="{{ request('sampai') }}">
                    </div>

                    <div class="col-md-4">
                        <label>Status Angsuran</label>
                        <select name="status" class="form-control">
                            <option value="">Semua Status</option>

                            @foreach (['menunggu', 'dibayar', 'terlambat'] as $status)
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

                    <a href="{{ route('laporan.angsuran') }}"
                       class="btn btn-secondary">
                        <i class="fas fa-sync-alt mr-1"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="row">

        {{-- TOTAL ANGSURAN --}}
        <div class="col-md-3">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $rekap['jumlah'] ?? 0 }}</h3>
                    <p>Total Angsuran</p>
                </div>
                <div class="icon">
                    <i class="fas fa-list-alt"></i>
                </div>
            </div>
        </div>

        {{-- TOTAL TAGIHAN --}}
        <div class="col-md-3">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>
                        Rp {{ number_format($rekap['tagihan'] ?? 0, 0, ',', '.') }}
                    </h3>
                    <p>Total Tagihan</p>
                </div>
                <div class="icon">
                    <i class="fas fa-file-invoice"></i>
                </div>
            </div>
        </div>

        {{-- TOTAL DIBAYAR --}}
        <div class="col-md-3">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>
                        Rp {{ number_format($rekap['dibayar'] ?? 0, 0, ',', '.') }}
                    </h3>
                    <p>Total Dibayar</p>
                </div>
                <div class="icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
        </div>

        {{-- TOTAL DENDA --}}
        <div class="col-md-3">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>
                        Rp {{ number_format($rekap['denda'] ?? 0, 0, ',', '.') }}
                    </h3>
                    <p>Total Denda</p>
                </div>
                <div class="icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL LAPORAN --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-table mr-1"></i> Data Laporan Angsuran
            </h3>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped table-hover">

                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Pinjaman</th>
                        <th>Nama Anggota</th>
                        <th>Angsuran Ke</th>
                        <th>Tanggal Jatuh Tempo</th>
                        <th>Nominal Tagihan</th>
                        <th>Nominal Dibayar</th>
                        <th>Denda</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($angsurans as $angsuran)
                        <tr>
                            <td>
                                {{ $loop->iteration + ($angsurans->firstItem() - 1) }}
                            </td>

                            <td>
                                {{ $angsuran->pinjaman->kode_pinjaman ?? '-' }}
                            </td>

                            <td>
                                {{ $angsuran->pinjaman->anggota->nama ?? '-' }}
                            </td>

                            <td>{{ $angsuran->angsuran_ke }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($angsuran->tanggal_jatuh_tempo)->format('d-m-Y') }}
                            </td>

                            <td>
                                Rp {{ number_format($angsuran->nominal_tagihan, 0, ',', '.') }}
                            </td>

                            <td>
                                Rp {{ number_format($angsuran->nominal_dibayar, 0, ',', '.') }}
                            </td>

                            <td>
                                Rp {{ number_format($angsuran->denda, 0, ',', '.') }}
                            </td>

                            <td>
                                @php
                                    $warna = [
                                        'menunggu' => 'warning',
                                        'dibayar' => 'success',
                                        'terlambat' => 'danger',
                                    ];
                                @endphp

                                <span class="badge badge-{{ $warna[$angsuran->status] ?? 'secondary' }}">
                                    {{ ucfirst($angsuran->status) }}
                                </span>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">
                                Tidak ada data angsuran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="card-footer clearfix">
            {{ $angsurans->withQueryString()->links() }}
        </div>
    </div>

</div>
@endsection

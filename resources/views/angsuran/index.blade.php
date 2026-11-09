@extends('layouts.app')




@section('content')
    <div class="container-fluid">

        {{-- Header --}}
        <div class="mb-4">
            <h1 class="h3 mb-1">Manajemen Angsuran</h1>
            <p class="text-muted mb-0">
                Kelola tagihan, pembayaran, dan riwayat angsuran pinjaman anggota.
            </p>
        </div>

        {{-- Notifikasi --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        {{-- Ringkasan Angsuran --}}
        <div class="row">

            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h4>Rp {{ number_format($ringkasan['total_tagihan'], 0, ',', '.') }}</h4>
                        <p>Total Tagihan</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h4>Rp {{ number_format($ringkasan['total_dibayar'], 0, ',', '.') }}</h4>
                        <p>Total Dibayar</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h4>Rp {{ number_format($ringkasan['sisa_tagihan'], 0, ',', '.') }}</h4>
                        <p>Sisa Tagihan</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h4>{{ $ringkasan['terlambat'] }}</h4>
                        <p>Angsuran Terlambat</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
            </div>

        </div>

        {{-- Ringkasan Status --}}
        <div class="row">

            <div class="col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-warning">
                        <i class="fas fa-clock"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Belum Dibayar</span>
                        <span class="info-box-number">
                            {{ $ringkasan['belum_bayar'] }} Angsuran
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-info">
                        <i class="fas fa-money-check-alt"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Dibayar Sebagian</span>
                        <span class="info-box-number">
                            {{ $ringkasan['sebagian'] }} Angsuran
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-success">
                        <i class="fas fa-check-circle"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Lunas</span>
                        <span class="info-box-number">
                            {{ $ringkasan['lunas'] }} Angsuran
                        </span>
                    </div>
                </div>
            </div>

        </div>

        {{-- Pencarian dan Filter --}}
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-search mr-1"></i>
                    Pencarian Angsuran
                </h3>
            </div>

            <div class="card-body">
                <form method="GET" action="{{ route('angsuran.index') }}">
                    <div class="row">

                        <div class="col-md-6 mb-2">
                            <label>Cari Pinjaman atau Anggota</label>
                            <input type="text" name="search" class="form-control"
                                placeholder="Masukkan kode pinjaman atau nama anggota..." value="{{ request('search') }}">
                        </div>

                        <div class="col-md-3 mb-2">
                            <label>Status Angsuran</label>
                            <select name="status" class="form-control">
                                <option value="">Semua Status</option>
                                <option value="belum_bayar" {{ request('status') == 'belum_bayar' ? 'selected' : '' }}>
                                    Belum Dibayar
                                </option>
                                <option value="sebagian" {{ request('status') == 'sebagian' ? 'selected' : '' }}>
                                    Dibayar Sebagian
                                </option>
                                <option value="lunas" {{ request('status') == 'lunas' ? 'selected' : '' }}>
                                    Lunas
                                </option>
                            </select>
                        </div>

                        <div class="col-md-3 mb-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary mr-2">
                                <i class="fas fa-search"></i> Cari
                            </button>

                            <a href="{{ route('angsuran.index') }}" class="btn btn-secondary">
                                <i class="fas fa-sync-alt"></i> Reset
                            </a>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        {{-- Tabel Angsuran --}}
        <div class="card card-outline card-primary">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-list mr-1"></i>
                    Daftar Angsuran
                </h3>

                <div class="card-tools">
                    <span class="badge badge-primary">
                        {{ $angsurans->total() }} Data
                    </span>
                </div>
            </div>

            <div class="card-body table-responsive p-0">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>No.</th>
                            <th>Kode Pinjaman</th>
                            <th>Nama Anggota</th>
                            <th>Angsuran Ke</th>
                            <th>Jatuh Tempo</th>
                            <th>Pokok</th>
                            <th>Bunga</th>
                            <th>Total Tagihan</th>
                            <th>Total Dibayar</th>
                            <th>Sisa Tagihan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($angsurans as $item)
                            <tr>
                                <td>{{ $angsurans->firstItem() + $loop->index }}</td>

                                <td>
                                    {{ $item->pinjaman->kode_pinjaman ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->pinjaman->anggota->nama ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->angsuran_ke }}
                                </td>

                                <td>
                                    {{ $item->jatuh_tempo?->format('d-m-Y') ?? '-' }}

                                    @if(
                                            $item->status !== 'lunas' &&
                                            $item->jatuh_tempo &&
                                            $item->jatuh_tempo->lt(today())
                                        )
                                        <br>
                                        <span class="badge badge-danger">Terlambat</span>
                                    @endif
                                </td>

                                <td>
                                    Rp {{ number_format($item->pokok, 0, ',', '.') }}
                                </td>

                                <td>
                                    Rp {{ number_format($item->bunga, 0, ',', '.') }}
                                </td>

                                <td>
                                    <strong>
                                        Rp {{ number_format($item->total_tagihan, 0, ',', '.') }}
                                    </strong>
                                </td>

                                <td class="text-success">
                                    Rp {{ number_format($item->total_dibayar, 0, ',', '.') }}
                                </td>

                                <td class="text-danger">
                                    <strong>
                                        Rp {{ number_format($item->sisa_tagihan, 0, ',', '.') }}
                                    </strong>
                                </td>

                                <td>
                                    @if($item->status === 'lunas')
                                        <span class="badge badge-success">Lunas</span>
                                    @elseif($item->status === 'sebagian')
                                        <span class="badge badge-info">Sebagian</span>
                                    @else
                                        <span class="badge badge-warning">Belum Dibayar</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('angsuran.show', $item->id) }}" class="btn btn-sm btn-info"
                                        title="Detail Angsuran">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center py-4">
                                    <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                                    <p class="mb-0">Belum ada data angsuran.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer clearfix">
                <div class="float-left text-muted">
                    Menampilkan {{ $angsurans->firstItem() ?? 0 }}
                    sampai {{ $angsurans->lastItem() ?? 0 }}
                    dari {{ $angsurans->total() }} data
                </div>

                <div class="float-right">
                    {{ $angsurans->links() }}
                </div>
            </div>

        </div>

    </div>
@endsection
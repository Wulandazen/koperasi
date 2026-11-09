
@extends('layouts.app')

@section('title', 'Detail Angsuran')
@section('page-title', 'Detail Angsuran')

@section('content')
    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">Detail Angsuran</h1>
                <p class="text-muted mb-0">
                    Informasi tagihan dan riwayat pembayaran anggota.
                </p>
            </div>

            <a href="{{ route('angsuran.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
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

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Pembayaran belum berhasil disimpan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Informasi Pinjaman --}}
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-file-invoice mr-1"></i>
                    Informasi Pinjaman
                </h3>
            </div>

            <div class="card-body table-responsive">
                <table class="table table-bordered mb-0">
                    <tr>
                        <th width="30%">Kode Pinjaman</th>
                        <td>{{ $angsuran->pinjaman->kode_pinjaman ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Nama Anggota</th>
                        <td>{{ $angsuran->pinjaman->anggota->nama ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Nomor Anggota</th>
                        <td>{{ $angsuran->pinjaman->anggota->no_anggota ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Angsuran Ke</th>
                        <td>{{ $angsuran->angsuran_ke }}</td>
                    </tr>
                    <tr>
                        <th>Tenor Pinjaman</th>
                        <td>{{ $angsuran->pinjaman->tenor_bulan }} Bulan</td>
                    </tr>
                    <tr>
                        <th>Jatuh Tempo</th>
                        <td>{{ $angsuran->jatuh_tempo?->format('d-m-Y') ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Ringkasan Tagihan --}}
        <div class="row">
            <div class="col-md-4">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h4>Rp {{ number_format($angsuran->total_tagihan, 0, ',', '.') }}</h4>
                        <p>Total Tagihan</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h4>Rp {{ number_format($angsuran->total_dibayar, 0, ',', '.') }}</h4>
                        <p>Total Dibayar</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h4>Rp {{ number_format($angsuran->sisa_tagihan, 0, ',', '.') }}</h4>
                        <p>Sisa Tagihan</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Rincian Tagihan --}}
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-list-alt mr-1"></i>
                    Rincian Tagihan
                </h3>
            </div>

            <div class="card-body table-responsive">
                <table class="table table-bordered mb-0">
                    <tr>
                        <th width="30%">Pokok Angsuran</th>
                        <td>Rp {{ number_format($angsuran->pokok, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Bunga</th>
                        <td>Rp {{ number_format($angsuran->bunga, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Total Tagihan</th>
                        <td><strong>Rp {{ number_format($angsuran->total_tagihan, 0, ',', '.') }}</strong></td>
                    </tr>
                    <tr>
                        <th>Total Dibayar</th>
                        <td class="text-success">Rp {{ number_format($angsuran->total_dibayar, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Sisa Tagihan</th>
                        <td class="text-danger">
                            <strong>Rp {{ number_format($angsuran->sisa_tagihan, 0, ',', '.') }}</strong>
                        </td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($angsuran->status === 'lunas')
                                <span class="badge badge-success">Lunas</span>
                            @elseif($angsuran->status === 'sebagian')
                                <span class="badge badge-info">Dibayar Sebagian</span>
                            @else
                                <span class="badge badge-warning">Belum Dibayar</span>
                            @endif

                            @if(
                                $angsuran->status !== 'lunas' &&
                                $angsuran->jatuh_tempo &&
                                $angsuran->jatuh_tempo->lt(today())
                            )
                                <span class="badge badge-danger">Terlambat</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Tanggal Pelunasan</th>
                        <td>{{ $angsuran->paid_at?->format('d-m-Y H:i') ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Form Pembayaran --}}
        @if($angsuran->status !== 'lunas' && $angsuran->pinjaman->status === 'berjalan')
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-money-bill-wave mr-1"></i>
                        Form Pembayaran Angsuran
                    </h3>
                </div>

                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        Pembayaran dapat dilakukan sebagian atau sekaligus.
                        Jumlah pembayaran tidak boleh melebihi sisa tagihan.
                    </div>

                    {{-- Route sudah disesuaikan menjadi angsuran.pay --}}
                    <form action="{{ route('angsuran.pay', $angsuran->id) }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label>Jumlah Pembayaran (Rp)</label>
                            <input
                                type="number"
                                name="nominal_dibayar"
                                class="form-control"
                                min="0.01"
                                max="{{ number_format($angsuran->sisa_tagihan, 2, '.', '') }}"
                                step="0.01"
                                value="{{ old('nominal_dibayar') }}"
                                placeholder="Masukkan jumlah pembayaran"
                                required
                            >

                            <small class="form-text text-muted">
                                Maksimal pembayaran:
                                Rp {{ number_format($angsuran->sisa_tagihan, 0, ',', '.') }}
                            </small>
                        </div>

                        <div class="form-group">
                            <label>Tanggal Pembayaran</label>
                            <input
                                type="date"
                                name="tanggal_bayar"
                                class="form-control"
                                max="{{ now()->toDateString() }}"
                                value="{{ old('tanggal_bayar', now()->toDateString()) }}"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label>Keterangan (Opsional)</label>
                            <textarea
                                name="keterangan"
                                class="form-control"
                                rows="3"
                                placeholder="Tambahkan keterangan pembayaran..."
                            >{{ old('keterangan') }}</textarea>
                        </div>

                        <button
                            type="submit"
                            class="btn btn-success"
                            onclick="return confirm('Apakah data pembayaran sudah benar?')"
                        >
                            <i class="fas fa-save"></i> Simpan Pembayaran
                        </button>
                    </form>
                </div>
            </div>
        @elseif($angsuran->status === 'lunas')
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                Angsuran ini sudah lunas. Tidak ada pembayaran tambahan yang diperlukan.
            </div>
        @else
            <div class="alert alert-warning">
                Pinjaman belum dalam status berjalan. Pembayaran belum dapat dilakukan.
            </div>
        @endif

        {{-- Riwayat Pembayaran --}}
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-history mr-1"></i>
                    Riwayat Pembayaran
                </h3>

                <div class="card-tools">
                    <span class="badge badge-info">
                        {{ $angsuran->pembayarans->count() }} Transaksi
                    </span>
                </div>
            </div>

            <div class="card-body table-responsive p-0">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>No.</th>
                            <th>Kode Pembayaran</th>
                            <th>Tanggal Bayar</th>
                            <th>Jumlah Bayar</th>
                            <th>Petugas</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($angsuran->pembayarans as $pembayaran)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $pembayaran->kode_pembayaran }}</td>
                                <td>{{ $pembayaran->tanggal_bayar?->format('d-m-Y') ?? '-' }}</td>
                                <td class="text-success">
                                    <strong>
                                        Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                                    </strong>
                                </td>
                                <td>{{ $pembayaran->petugas->name ?? 'Tidak diketahui' }}</td>
                                <td>{{ $pembayaran->keterangan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-3">
                                    Belum ada riwayat pembayaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection

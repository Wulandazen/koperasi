@extends('layouts.app')

@section('title', 'Detail Angsuran')
@section('page-title', 'Detail Angsuran')

@section('content')
<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-money-check-alt mr-2"></i>
                Informasi Angsuran
            </h3>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered">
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
                    <td>{{ $angsuran->pinjaman->tenor_bulan ?? '-' }} Bulan</td>
                </tr>
                <tr>
                    <th>Tanggal Jatuh Tempo</th>
                    <td>{{ $angsuran->tanggal_jatuh_tempo?->format('d-m-Y') ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Nominal Tagihan</th>
                    <td>
                        Rp {{ number_format($angsuran->nominal_tagihan, 0, ',', '.') }}
                    </td>
                </tr>
                <tr>
                    <th>Denda</th>
                    <td>
                        Rp {{ number_format($angsuran->denda, 0, ',', '.') }}
                    </td>
                </tr>
                <tr>
                    <th>Nominal Dibayar</th>
                    <td>
                        Rp {{ number_format($angsuran->nominal_dibayar, 0, ',', '.') }}
                    </td>
                </tr>
                <tr>
                    <th>Tanggal Bayar</th>
                    <td>{{ $angsuran->tanggal_bayar?->format('d-m-Y') ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if ($angsuran->status === 'dibayar')
                            <span class="badge badge-success">Dibayar</span>
                        @elseif ($angsuran->status === 'terlambat')
                            <span class="badge badge-danger">Terlambat</span>
                        @else
                            <span class="badge badge-warning">Menunggu</span>
                        @endif
                    </td>
                </tr>
            </table>

            <a href="{{ route('angsuran.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

</div>
@endsection

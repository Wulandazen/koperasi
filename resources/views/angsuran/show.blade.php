@extends('layouts.app')

@section('title', 'Detail Angsuran')
@section('page-title', 'Detail Angsuran')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Informasi Angsuran</h3>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>Kode Pinjaman</th>
                <td>{{ $angsuran->pinjaman->kode_pinjaman ?? '-' }}</td>
            </tr>
            <tr>
                <th>Nama Anggota</th>
                <td>{{ $angsuran->pinjaman->anggota->nama ?? '-' }}</td>
            </tr>
            <tr>
                <th>Angsuran Ke</th>
                <td>{{ $angsuran->angsuran_ke }}</td>
            </tr>
            <tr>
                <th>Tanggal Jatuh Tempo</th>
                <td>{{ $angsuran->tanggal_jatuh_tempo->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <th>Nominal Tagihan</th>
                <td>Rp {{ number_format($angsuran->nominal_tagihan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Nominal Dibayar</th>
                <td>Rp {{ number_format($angsuran->nominal_dibayar, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Denda</th>
                <td>Rp {{ number_format($angsuran->denda, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Tanggal Bayar</th>
                <td>{{ $angsuran->tanggal_bayar?->format('d-m-Y') ?? '-' }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ ucfirst($angsuran->status) }}</td>
            </tr>
        </table>

        <a href="{{ route('angsuran.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>
</div>
@endsection

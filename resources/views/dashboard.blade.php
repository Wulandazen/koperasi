@extends('layouts.app')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard Koperasi')

@section('content')

<div class="row">

    <!-- Total Anggota -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $totalAnggota }}</h3>
                <p>Total Anggota</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
            <a href="{{ route('anggotas.index') }}" class="small-box-footer">
                Lihat Data <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Total Simpanan -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3 style="font-size: 23px">
                    Rp{{ number_format($totalSimpanan, 0, ',', '.') }}
                </h3>
                <p>Total Simpanan Terverifikasi</p>
            </div>
            <div class="icon">
                <i class="fas fa-wallet"></i>
            </div>
            <a href="{{ route('simpanans.index') }}" class="small-box-footer">
                Lihat Simpanan <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Total Pinjaman -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $totalPinjaman }}</h3>
                <p>Total Pengajuan Pinjaman</p>
            </div>
            <div class="icon">
                <i class="fas fa-hand-holding-usd"></i>
            </div>
            <a href="{{ route('pinjaman.index') }}" class="small-box-footer">
                Lihat Pinjaman <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Total Angsuran -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $totalAngsuran }}</h3>
                <p>Angsuran Sudah Dibayar</p>
            </div>
            <div class="icon">
                <i class="fas fa-money-check-alt"></i>
            </div>
            <a href="{{ route('angsuran.index') }}" class="small-box-footer">
                Lihat Angsuran <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Selamat Datang</h3>
    </div>

    <div class="card-body">
        Selamat datang,
        <strong>{{ auth()->user()->name }}</strong>,
        di aplikasi KoperasiKu.
    </div>
</div>

@endsection

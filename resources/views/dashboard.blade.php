@extends('layouts.app')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard Koperasi')

@section('content')

@php
    $user = auth()->user();
    $isPengelola = $user->hasAnyRole(['admin', 'pengurus']);
@endphp

<div class="container-fluid">

    {{-- KARTU STATISTIK --}}
    <div class="row">

        {{-- TOTAL ANGGOTA: ADMIN DAN PENGURUS --}}
        @if ($isPengelola)

            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ $totalAnggota }}</h3>
                        <p>Total Anggota</p>
                    </div>

                    <div class="icon">
                        <i class="fas fa-users"></i>
                    </div>

                    <a href="{{ route('anggotas.index') }}"
                       class="small-box-footer">
                        Lihat Data
                        <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

        @endif


        {{-- TOTAL SIMPANAN --}}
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

                <a href="{{ route('simpanans.index') }}"
                   class="small-box-footer">
                    Lihat Simpanan
                    <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>


        {{-- TOTAL PINJAMAN --}}
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $totalPinjaman }}</h3>
                    <p>Total Pengajuan Pinjaman</p>
                </div>

                <div class="icon">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>

                <a href="{{ route('pinjaman.index') }}"
                   class="small-box-footer">
                    Lihat Pinjaman
                    <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>


        {{-- TOTAL ANGSURAN --}}
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ $totalAngsuran }}</h3>
                    <p>Angsuran Sudah Dibayar</p>
                </div>

                <div class="icon">
                    <i class="fas fa-money-check-alt"></i>
                </div>

                <a href="{{ route('angsuran.index') }}"
                   class="small-box-footer">
                    Lihat Angsuran
                    <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

    </div>


    {{-- KARTU SELAMAT DATANG --}}
    <div class="card shadow-sm">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-home mr-1"></i>
                Selamat Datang
            </h3>
        </div>

        <div class="card-body">

            <h5>
                Selamat datang,
                <strong>{{ $user->name }}</strong>!
            </h5>

            <p class="mb-2">
                Anda sedang menggunakan aplikasi KoperasiKu.
            </p>

            <p class="mb-0">
                Role akun:
                @if ($user->role === 'admin')
                    <span class="badge badge-danger">Administrator</span>
                @elseif ($user->role === 'pengurus')
                    <span class="badge badge-primary">Pengurus</span>
                @else
                    <span class="badge badge-info">User</span>
                @endif
            </p>

        </div>

    </div>

</div>

@endsection

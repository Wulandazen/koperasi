
@extends('layouts.app')

@section('title', 'Detail Pinjaman')
@section('page-title', 'Detail Pinjaman')

@section('content')
    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-1">Detail Pinjaman</h4>
                <p class="text-muted mb-0">
                    Informasi lengkap pengajuan dan proses pinjaman anggota.
                </p>
            </div>

            <a href="{{ route('pinjaman.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle mr-1"></i>
                {{ session('success') }}

                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle mr-1"></i>
                {{ session('error') }}

                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Ringkasan Pinjaman --}}
        <div class="row">

            <div class="col-lg-4 col-md-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h4>Rp {{ number_format((float) $pinjaman->nominal_pinjaman, 0, ',', '.') }}</h4>
                        <p>Nominal Pengajuan</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h4>
                            Rp {{ number_format((float) ($pinjaman->jumlah_disetujui ?? 0), 0, ',', '.') }}
                        </h4>
                        <p>Jumlah Disetujui</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h4>{{ $pinjaman->tenor_bulan }} Bulan</h4>
                        <p>Tenor Pinjaman</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                </div>
            </div>

        </div>

        {{-- Informasi Pinjaman --}}
        <div class="card card-primary card-outline">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-info-circle mr-1"></i>
                    Informasi Pinjaman
                </h3>
            </div>

            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped">

                    <tr>
                        <th width="30%">Kode Pinjaman</th>
                        <td>
                            <strong>{{ $pinjaman->kode_pinjaman }}</strong>
                        </td>
                    </tr>

                    <tr>
                        <th>Nama Anggota</th>
                        <td>{{ $pinjaman->anggota->nama ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Nomor Anggota</th>
                        <td>{{ $pinjaman->anggota->no_anggota ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Nominal Pengajuan</th>
                        <td>
                            Rp {{ number_format((float) $pinjaman->nominal_pinjaman, 2, ',', '.') }}
                        </td>
                    </tr>

                    <tr>
                        <th>Jumlah Disetujui</th>
                        <td>
                            @if ($pinjaman->jumlah_disetujui !== null)
                                <strong class="text-success">
                                    Rp {{ number_format((float) $pinjaman->jumlah_disetujui, 2, ',', '.') }}
                                </strong>
                            @else
                                -
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th>Tujuan Pinjaman</th>
                        <td>{{ $pinjaman->tujuan ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Tenor</th>
                        <td>{{ $pinjaman->tenor_bulan }} Bulan</td>
                    </tr>

                    <tr>
                        <th>Bunga</th>
                        <td>{{ number_format((float) $pinjaman->bunga_persen, 2, ',', '.') }}% per tahun</td>
                    </tr>

                    <tr>
                        <th>Tanggal Pengajuan</th>
                        <td>
                            {{ $pinjaman->tanggal_pengajuan?->format('d-m-Y') ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Tanggal Persetujuan</th>
                        <td>
                            {{ $pinjaman->approved_at?->format('d-m-Y H:i') ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Pengurus yang Memproses</th>
                        <td>{{ $pinjaman->pengurus->name ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Catatan Persetujuan / Penolakan</th>
                        <td>{{ $pinjaman->catatan_persetujuan ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Tanggal Pencairan</th>
                        <td>
                            {{ $pinjaman->tanggal_pencairan?->format('d-m-Y') ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Tanggal Pelunasan</th>
                        <td>
                            {{ $pinjaman->lunas_at?->format('d-m-Y H:i') ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Dibuat Oleh</th>
                        <td>{{ $pinjaman->pembuat->name ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Status Pinjaman</th>
                        <td>
                            @switch($pinjaman->status)
                                @case('diajukan')
                                    <span class="badge badge-warning p-2">Diajukan</span>
                                @break

                                @case('disetujui')
                                    <span class="badge badge-info p-2">Disetujui</span>
                                @break

                                @case('ditolak')
                                    <span class="badge badge-danger p-2">Ditolak</span>
                                @break

                                @case('berjalan')
                                    <span class="badge badge-primary p-2">Berjalan / Dicairkan</span>
                                @break

                                @case('lunas')
                                    <span class="badge badge-success p-2">Lunas</span>
                                @break

                                @default
                                    <span class="badge badge-secondary p-2">
                                        {{ ucfirst($pinjaman->status) }}
                                    </span>
                            @endswitch
                        </td>
                    </tr>

                </table>
            </div>
        </div>

        {{-- Tindakan Pinjaman --}}
        <div class="card card-success card-outline">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-tasks mr-1"></i>
                    Tindakan Pinjaman
                </h3>
            </div>

            <div class="card-body">

                @if (auth()->user()?->role !== 'admin')

                    <div class="alert alert-info mb-0">
                        <i class="fas fa-info-circle mr-1"></i>
                        Anda hanya dapat melihat informasi pinjaman.
                        Tindakan persetujuan dan pencairan hanya dapat dilakukan oleh Admin.
                    </div>

                @else

                    {{-- Status Diajukan --}}
                    @if ($pinjaman->status === 'diajukan')

                        <h5>Persetujuan Pinjaman</h5>

                        <a href="{{ route('pinjaman.edit', $pinjaman->id) }}"
                            class="btn btn-warning mb-3">
                            <i class="fas fa-edit mr-1"></i> Edit Pinjaman
                        </a>

                        <hr>

                        <form action="{{ route('pinjaman.setujui', $pinjaman->id) }}"
                            method="POST">
                            @csrf
                            @method('PATCH')

                            <div class="form-group">
                                <label>Jumlah Disetujui (Rp)</label>

                                <input type="number"
                                    name="jumlah_disetujui"
                                    class="form-control"
                                    min="1"
                                    max="{{ $pinjaman->nominal_pinjaman }}"
                                    step="0.01"
                                    value="{{ old('jumlah_disetujui', $pinjaman->nominal_pinjaman) }}"
                                    required>
                            </div>

                            <div class="form-group">
                                <label>Catatan Persetujuan</label>

                                <textarea name="catatan_persetujuan"
                                    class="form-control"
                                    rows="2">{{ old('catatan_persetujuan') }}</textarea>
                            </div>

                            <button type="submit"
                                class="btn btn-success"
                                onclick="return confirm('Apakah kamu yakin ingin menyetujui pinjaman ini?')">
                                <i class="fas fa-check mr-1"></i> Setujui Pinjaman
                            </button>
                        </form>

                        <hr>

                        <h5>Penolakan Pinjaman</h5>

                        <form action="{{ route('pinjaman.tolak', $pinjaman->id) }}"
                            method="POST">
                            @csrf
                            @method('PATCH')

                            <div class="form-group">
                                <label>Alasan Penolakan</label>

                                <textarea name="catatan_persetujuan"
                                    class="form-control"
                                    rows="2"
                                    required>{{ old('catatan_persetujuan') }}</textarea>
                            </div>

                            <button type="submit"
                                class="btn btn-danger"
                                onclick="return confirm('Apakah kamu yakin ingin menolak pinjaman ini?')">
                                <i class="fas fa-times mr-1"></i> Tolak Pinjaman
                            </button>
                        </form>

                    {{-- Status Disetujui --}}
                    @elseif ($pinjaman->status === 'disetujui')

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle mr-1"></i>
                            Pinjaman telah disetujui dan menunggu pencairan.
                        </div>

                        <form action="{{ route('pinjaman.cairkan', $pinjaman->id) }}"
                            method="POST">
                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                class="btn btn-primary"
                                onclick="return confirm('Apakah pinjaman ini sudah benar-benar dicairkan?')">
                                <i class="fas fa-money-bill-wave mr-1"></i> Cairkan Pinjaman
                            </button>
                        </form>

                    {{-- Status Berjalan --}}
                    @elseif ($pinjaman->status === 'berjalan')

                        <div class="alert alert-primary">
                            <i class="fas fa-info-circle mr-1"></i>
                            Pinjaman sudah dicairkan dan sedang berjalan.
                            Status lunas akan diperbarui otomatis setelah seluruh angsuran dibayar.
                        </div>

                        <a href="{{ route('angsuran.index') }}" class="btn btn-primary">
                            <i class="fas fa-list mr-1"></i> Lihat Daftar Angsuran
                        </a>

                    {{-- Status Ditolak --}}
                    @elseif ($pinjaman->status === 'ditolak')

                        <div class="alert alert-danger mb-0">
                            <i class="fas fa-times-circle mr-1"></i>
                            Pinjaman telah ditolak.
                        </div>

                    {{-- Status Lunas --}}
                    @elseif ($pinjaman->status === 'lunas')

                        <div class="alert alert-success mb-0">
                            <i class="fas fa-check-circle mr-1"></i>
                            Seluruh angsuran telah dibayar. Pinjaman dinyatakan lunas.
                        </div>

                    @endif

                @endif

            </div>
        </div>

    </div>
@endsection


@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Detail Pinjaman</h1>

        <a href="{{ route('pinjaman.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Informasi Pinjaman --}}
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Informasi Pinjaman</h3>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th width="30%">Kode Pinjaman</th>
                    <td>{{ $pinjaman->kode_pinjaman }}</td>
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
                    <td>Rp {{ number_format($pinjaman->nominal_pinjaman, 0, ',', '.') }}</td>
                </tr>

                <tr>
                    <th>Jumlah Disetujui</th>
                    <td>
                        @if ($pinjaman->jumlah_disetujui !== null)
                            Rp {{ number_format($pinjaman->jumlah_disetujui, 0, ',', '.') }}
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
                    <td>{{ $pinjaman->bunga_persen }}%</td>
                </tr>

                <tr>
                    <th>Tanggal Pengajuan</th>
                    <td>{{ $pinjaman->tanggal_pengajuan?->format('d-m-Y') ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Tanggal Persetujuan</th>
                    <td>{{ $pinjaman->approved_at?->format('d-m-Y H:i') ?? '-' }}</td>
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
                    <td>{{ $pinjaman->tanggal_pencairan?->format('d-m-Y') ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Tanggal Pelunasan</th>
                    <td>{{ $pinjaman->lunas_at?->format('d-m-Y H:i') ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Dibuat Oleh</th>
                    <td>{{ $pinjaman->pembuat->name ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>
                        @if ($pinjaman->status == 'diajukan')
                            <span class="badge badge-warning">Diajukan</span>
                        @elseif ($pinjaman->status == 'disetujui')
                            <span class="badge badge-info">Disetujui</span>
                        @elseif ($pinjaman->status == 'ditolak')
                            <span class="badge badge-danger">Ditolak</span>
                        @elseif ($pinjaman->status == 'berjalan')
                            <span class="badge badge-primary">Berjalan / Dicairkan</span>
                        @elseif ($pinjaman->status == 'lunas')
                            <span class="badge badge-success">Lunas</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    </div>

    {{-- Tindakan Pinjaman --}}
    <div class="card card-success">
        <div class="card-header">
            <h3 class="card-title">Tindakan Pinjaman</h3>
        </div>

        <div class="card-body">

            {{-- Status Diajukan --}}
            @if ($pinjaman->status == 'diajukan')

                <a href="{{ route('pinjaman.edit', $pinjaman->id) }}"
                   class="btn btn-warning mb-2">
                    <i class="fas fa-edit"></i> Edit
                </a>

                <hr>

                {{-- Form Persetujuan --}}
                <h5>Setujui Pinjaman</h5>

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
                        <i class="fas fa-check"></i> Setujui Pinjaman
                    </button>
                </form>

                <hr>

                {{-- Form Penolakan --}}
                <h5>Tolak Pinjaman</h5>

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
                        <i class="fas fa-times"></i> Tolak Pinjaman
                    </button>
                </form>

            {{-- Status Disetujui --}}
            @elseif ($pinjaman->status == 'disetujui')

                <div class="alert alert-info">
                    Pinjaman telah disetujui dan menunggu pencairan.
                </div>

                <form action="{{ route('pinjaman.cairkan', $pinjaman->id) }}"
                      method="POST">
                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            class="btn btn-primary"
                            onclick="return confirm('Apakah pinjaman ini sudah benar-benar dicairkan?')">
                        <i class="fas fa-money-bill-wave"></i> Cairkan Pinjaman
                    </button>
                </form>

            {{-- Status Berjalan --}}
            @elseif ($pinjaman->status == 'berjalan')

                <div class="alert alert-primary">
                    Pinjaman sudah dicairkan dan sedang berjalan.
                </div>

                <form action="{{ route('pinjaman.lunas', $pinjaman->id) }}"
                      method="POST">
                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            class="btn btn-success"
                            onclick="return confirm('Apakah pinjaman ini benar-benar sudah lunas?')">
                        <i class="fas fa-check-circle"></i> Tandai Lunas
                    </button>
                </form>

            {{-- Status Ditolak --}}
            @elseif ($pinjaman->status == 'ditolak')

                <div class="alert alert-danger">
                    Pinjaman telah ditolak.
                </div>

            {{-- Status Lunas --}}
            @elseif ($pinjaman->status == 'lunas')

                <div class="alert alert-success">
                    Pinjaman telah dinyatakan lunas.
                </div>

            @endif

        </div>
    </div>

</div>
@endsection

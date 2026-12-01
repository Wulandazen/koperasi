@extends('layouts.app')

@section('title', 'Data Angsuran')
@section('page-title', 'Data Angsuran')

@section('content')
<div class="container-fluid">

    {{-- Notifikasi berhasil --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- Notifikasi error --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <div class="card">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-money-check-alt mr-2"></i>
                Daftar Angsuran
            </h3>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Pinjaman</th>
                        <th>Nama Anggota</th>
                        <th>Angsuran Ke</th>
                        <th>Jatuh Tempo</th>
                        <th>Tagihan</th>
                        <th>Denda</th>
                        <th>Dibayar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($angsurans as $item)

                        <tr>

                            <td>
                                {{ $angsurans->firstItem() + $loop->index }}
                            </td>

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
                                {{ $item->tanggal_jatuh_tempo
                                    ? \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                Rp {{ number_format((float) $item->nominal_tagihan, 0, ',', '.') }}
                            </td>

                            <td>
                                Rp {{ number_format((float) $item->denda, 0, ',', '.') }}
                            </td>

                            <td>
                                Rp {{ number_format((float) $item->nominal_dibayar, 0, ',', '.') }}
                            </td>

                            <td>
                                @if ($item->status === 'dibayar')
                                    <span class="badge badge-success">
                                        Dibayar
                                    </span>
                                @elseif ($item->status === 'terlambat')
                                    <span class="badge badge-danger">
                                        Terlambat
                                    </span>
                                @else
                                    <span class="badge badge-warning">
                                        Menunggu
                                    </span>
                                @endif
                            </td>

                            <td>

                                {{-- Tombol detail untuk semua role yang berhak --}}
                                <a href="{{ route('angsuran.show', $item->id) }}"
                                   class="btn btn-info btn-sm"
                                   title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>

                                {{-- Tombol pembayaran khusus Admin dan Pengurus --}}
                                @if (
                                    auth()->user()->hasAnyRole(['admin', 'pengurus']) &&
                                    $item->status !== 'dibayar' &&
                                    $item->pinjaman?->status === 'berjalan'
                                )

                                    <form action="{{ route('angsuran.bayar', $item->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Catat pembayaran penuh angsuran ini?')">

                                        @csrf

                                        <button type="submit"
                                                class="btn btn-success btn-sm"
                                                title="Bayar Angsuran">
                                            <i class="fas fa-check"></i>
                                        </button>

                                    </form>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10" class="text-center">
                                Belum ada jadwal angsuran.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="card-footer">
            {{ $angsurans->links() }}
        </div>

    </div>

</div>
@endsection

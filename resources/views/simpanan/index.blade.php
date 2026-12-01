@extends('layouts.app')

@section('title', 'Data Simpanan')

@section('content')
    <div class="container-fluid py-4">

        @php
            $user = auth()->user();
            $isPengelola = $user->hasAnyRole(['admin', 'pengurus']);
        @endphp

        {{-- Header --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h3 class="mb-1">Data Simpanan</h3>
                <p class="text-muted mb-0">
                    Transaksi simpanan anggota koperasi.
                </p>
            </div>

            @if ($isPengelola)
                <a href="{{ route('simpanans.create') }}" class="btn btn-primary">
                    + Tambah Simpanan
                </a>
            @endif
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        {{-- Ringkasan Simpanan --}}
        <div class="row g-3 mb-4">
            @foreach ([
                ['label' => 'Simpanan Pokok', 'value' => $rekap->total_pokok],
                ['label' => 'Simpanan Wajib', 'value' => $rekap->total_wajib],
                ['label' => 'Simpanan Sukarela', 'value' => $rekap->total_sukarela],
                ['label' => 'Total Terverifikasi', 'value' => $rekap->total_simpanan],
            ] as $card)
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-muted small">
                                {{ $card['label'] }}
                            </div>

                            <div class="fs-5 fw-bold mt-2">
                                Rp {{ number_format((float) $card['value'], 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Tabel Simpanan --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body">

                {{-- Pencarian dan Filter --}}
                <form method="GET" action="{{ route('simpanans.index') }}">

                    <div class="d-flex flex-wrap gap-2 mb-3">

                        <div class="input-group flex-grow-1">
                            <span class="input-group-text bg-white">
                                Cari
                            </span>

                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Masukkan kode transaksi atau nama anggota..."
                                value="{{ request('search') }}"
                            >
                        </div>

                        <button type="submit" class="btn btn-primary px-4">
                            Cari
                        </button>

                        <button
                            class="btn btn-outline-secondary"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#filterLainnya"
                            aria-expanded="{{ request()->hasAny(['jenis', 'status', 'dari', 'sampai']) ? 'true' : 'false' }}"
                            aria-controls="filterLainnya"
                        >
                            Filter Lainnya
                        </button>
                    </div>

                    {{-- Filter Tambahan --}}
                    <div
                        class="collapse {{ request()->hasAny(['jenis', 'status', 'dari', 'sampai']) ? 'show' : '' }}"
                        id="filterLainnya"
                    >
                        <div class="border rounded p-3 mb-4 bg-light">

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <strong>Filter Data Simpanan</strong>
                                <span class="text-muted small">Sesuaikan pencarian</span>
                            </div>

                            <div class="row g-3">

                                <div class="col-md-6 col-lg-3">
                                    <label class="form-label">Jenis Simpanan</label>

                                    <select name="jenis" class="form-select">
                                        <option value="">Semua Jenis</option>

                                        <option value="pokok" @selected(request('jenis') === 'pokok')>
                                            Pokok
                                        </option>

                                        <option value="wajib" @selected(request('jenis') === 'wajib')>
                                            Wajib
                                        </option>

                                        <option value="sukarela" @selected(request('jenis') === 'sukarela')>
                                            Sukarela
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-6 col-lg-3">
                                    <label class="form-label">Status</label>

                                    <select name="status" class="form-select">
                                        <option value="">Semua Status</option>

                                        @foreach ([
                                            'menunggu',
                                            'terverifikasi',
                                            'ditolak',
                                            'dibatalkan'
                                        ] as $status)
                                            <option value="{{ $status }}" @selected(request('status') === $status)>
                                                {{ ucfirst($status) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6 col-lg-3">
                                    <label class="form-label">Dari Tanggal</label>

                                    <input
                                        type="date"
                                        name="dari"
                                        class="form-control"
                                        value="{{ request('dari') }}"
                                    >
                                </div>

                                <div class="col-md-6 col-lg-3">
                                    <label class="form-label">Sampai Tanggal</label>

                                    <input
                                        type="date"
                                        name="sampai"
                                        class="form-control"
                                        value="{{ request('sampai') }}"
                                    >
                                </div>

                            </div>

                            <div class="d-flex flex-wrap justify-content-end gap-2 mt-3">

                                <a href="{{ route('simpanans.index') }}" class="btn btn-outline-secondary">
                                    Reset
                                </a>

                                <button type="submit" class="btn btn-primary">
                                    Terapkan Filter
                                </button>

                            </div>
                        </div>
                    </div>
                </form>

                {{-- Tabel Data --}}
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle">

                        <thead class="table-primary">
                            <tr>
                                <th>No.</th>
                                <th>Kode</th>
                                <th>Anggota</th>
                                <th>Jenis</th>
                                <th>Nominal</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th style="min-width: 150px;">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($simpanan as $item)
                                <tr>
                                    <td>
                                        {{ $simpanan->firstItem() + $loop->index }}
                                    </td>

                                    <td>{{ $item->kode_transaksi }}</td>

                                    <td>
                                        {{ $item->anggota->nama ?? '-' }}
                                        <br>
                                        <small class="text-muted">
                                            {{ $item->anggota->no_anggota ?? '-' }}
                                        </small>
                                    </td>

                                    <td>{{ ucfirst($item->jenis) }}</td>

                                    <td class="text-nowrap">
                                        Rp {{ number_format((float) $item->nominal, 0, ',', '.') }}
                                    </td>

                                    <td class="text-nowrap">
                                        {{ $item->tanggal_transaksi
                                            ? \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d-m-Y')
                                            : '-' }}
                                    </td>

                                    <td>
                                        @php
                                            $badge = [
                                                'menunggu' => 'warning',
                                                'terverifikasi' => 'success',
                                                'ditolak' => 'danger',
                                                'dibatalkan' => 'secondary',
                                            ][$item->status] ?? 'secondary';
                                        @endphp

                                        <span class="badge text-bg-{{ $badge }}">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="d-flex flex-wrap gap-1">

                                            <a
                                                href="{{ route('simpanans.show', $item) }}"
                                                class="btn btn-sm btn-info text-white"
                                            >
                                                Detail
                                            </a>

                                            @if ($isPengelola && $item->status === 'menunggu')

                                                <a
                                                    href="{{ route('simpanans.edit', $item) }}"
                                                    class="btn btn-sm btn-warning"
                                                >
                                                    Edit
                                                </a>

                                                <form
                                                    action="{{ route('simpanans.destroy', $item) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin membatalkan transaksi ini?')"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        Batalkan
                                                    </button>
                                                </form>

                                                <form
                                                    action="{{ route('simpanans.verifikasi', $item) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Verifikasi simpanan ini?')"
                                                >
                                                    @csrf

                                                    <button type="submit" class="btn btn-sm btn-success">
                                                        Verifikasi
                                                    </button>
                                                </form>

                                                <form
                                                    action="{{ route('simpanans.tolak', $item) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Tolak simpanan ini?')"
                                                >
                                                    @csrf

                                                    <input
                                                        type="hidden"
                                                        name="alasan_penolakan"
                                                        value="Ditolak oleh pengelola."
                                                    >

                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        Tolak
                                                    </button>
                                                </form>

                                            @endif

                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        Tidak ada data simpanan yang ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{-- Pagination --}}
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                    <small class="text-muted">
                        Menampilkan {{ $simpanan->count() }} dari
                        {{ $simpanan->total() }} transaksi
                    </small>

                    {{ $simpanan->links() }}

                </div>

            </div>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3">Tambah Pinjaman</h1>
            <a href="{{ route('pinjaman.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Form Tambah Pinjaman</h3>
            </div>

            <form action="{{ route('pinjaman.store') }}" method="POST">
                @csrf

                <div class="card-body">

                    {{-- Anggota --}}
                    <div class="form-group">
                        <label>Anggota</label>
                        <select name="anggota_id" class="form-control @error('anggota_id') is-invalid @enderror">
                            <option value="">-- Pilih Anggota --</option>

                            @foreach ($anggotas as $anggota)
                                <option value="{{ $anggota->id }}" {{ old('anggota_id') == $anggota->id ? 'selected' : '' }}>
                                    {{ $anggota->no_anggota }} - {{ $anggota->nama }}
                                </option>
                            @endforeach
                        </select>

                        @error('anggota_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Nominal Pinjaman --}}
                    <div class="form-group">
                        <label>Nominal Pengajuan (Rp)</label>
                        <input type="number" name="nominal_pinjaman"
                            class="form-control @error('nominal_pinjaman') is-invalid @enderror"
                            value="{{ old('nominal_pinjaman') }}" min="1" placeholder="Masukkan nominal pinjaman">

                        @error('nominal_pinjaman')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tujuan Pinjaman --}}
                    <div class="form-group">
                        <label>Tujuan Pinjaman</label>
                        <textarea name="tujuan" class="form-control @error('tujuan') is-invalid @enderror" rows="3"
                            placeholder="Jelaskan tujuan pengajuan pinjaman">{{ old('tujuan') }}</textarea>

                        @error('tujuan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tenor --}}
                    <div class="form-group">
                        <label>Tenor (Bulan)</label>
                        <input type="number" name="tenor_bulan"
                            class="form-control @error('tenor_bulan') is-invalid @enderror" value="{{ old('tenor_bulan') }}"
                            min="1" placeholder="Masukkan tenor pinjaman">

                        @error('tenor_bulan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Bunga --}}
                    <div class="form-group">
                        <label>Bunga (%)</label>
                        <input type="number" name="bunga_persen"
                            class="form-control @error('bunga_persen') is-invalid @enderror"
                            value="{{ old('bunga_persen', 0) }}" min="0" step="0.01" placeholder="Masukkan bunga pinjaman">

                        @error('bunga_persen')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tanggal Pengajuan --}}
                    <div class="form-group">
                        <label>Tanggal Pengajuan</label>
                        <input type="date" name="tanggal_pengajuan"
                            class="form-control @error('tanggal_pengajuan') is-invalid @enderror"
                            value="{{ old('tanggal_pengajuan', date('Y-m-d')) }}">

                        @error('tanggal_pengajuan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Pinjaman
                    </button>

                    <a href="{{ route('pinjaman.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>
        </div>

    </div>
@endsection
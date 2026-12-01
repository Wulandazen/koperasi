<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pinjaman KoperasiKu</title>

    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #17365D;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }

        .header h1 {
            margin: 0;
            color: #17365D;
            font-size: 24px;
        }

        .header p {
            margin: 5px 0 0;
            font-size: 12px;
        }

        .info {
            margin-bottom: 15px;
            font-size: 10px;
        }

        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        .summary td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        .summary .label {
            background: #4472C4;
            color: white;
            font-weight: bold;
        }

        .summary .value {
            background: #D9EAF7;
            font-size: 14px;
            font-weight: bold;
        }

        .data {
            width: 100%;
            border-collapse: collapse;
        }

        .data th {
            background: #17365D;
            color: white;
            padding: 8px 5px;
            border: 1px solid #17365D;
            text-align: center;
        }

        .data td {
            border: 1px solid #bbb;
            padding: 7px 5px;
        }

        .data tbody tr:nth-child(even) {
            background: #EAF2F8;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 10px;
        }

        .empty {
            text-align: center;
            padding: 15px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>KOPERASIKU</h1>
        <p>LAPORAN DATA PINJAMAN</p>
    </div>

    <div class="info">
        <strong>Periode:</strong>
        {{ request('dari') ? \Carbon\Carbon::parse(request('dari'))->format('d-m-Y') : 'Semua tanggal' }}
        sampai
        {{ request('sampai') ? \Carbon\Carbon::parse(request('sampai'))->format('d-m-Y') : 'Semua tanggal' }}

        <br>

        <strong>Status:</strong>
        {{ request('status') ? ucfirst(request('status')) : 'Semua status' }}

        <br>

        <strong>Tanggal Cetak:</strong>
        {{ now()->format('d-m-Y H:i') }}
    </div>

    <table class="summary">
        <tr>
            <td class="label">JUMLAH PINJAMAN</td>
            <td class="label">TOTAL PENGAJUAN</td>
            <td class="label">TOTAL DISETUJUI</td>
        </tr>

        <tr>
            <td class="value">
                {{ $rekap['jumlah'] }}
            </td>

            <td class="value">
                Rp {{ number_format($rekap['pengajuan'], 0, ',', '.') }}
            </td>

            <td class="value">
                Rp {{ number_format($rekap['disetujui'], 0, ',', '.') }}
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="16%">Kode Pinjaman</th>
                <th width="13%">Tanggal Pengajuan</th>
                <th width="21%">Nama Anggota</th>
                <th width="14%">Nominal Pengajuan</th>
                <th width="14%">Nominal Disetujui</th>
                <th width="8%">Tenor</th>
                <th width="10%">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pinjamans as $index => $pinjaman)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>

                    <td>{{ $pinjaman->kode_pinjaman }}</td>

                    <td class="center">
                        {{ \Carbon\Carbon::parse($pinjaman->tanggal_pengajuan)->format('d-m-Y') }}
                    </td>

                    <td>
                        {{ $pinjaman->anggota->nama ?? '-' }}
                    </td>

                    <td class="right">
                        Rp {{ number_format($pinjaman->nominal_pinjaman, 0, ',', '.') }}
                    </td>

                    <td class="right">
                        Rp {{ number_format($pinjaman->jumlah_disetujui ?? 0, 0, ',', '.') }}
                    </td>

                    <td class="center">
                        {{ $pinjaman->tenor_bulan }} Bulan
                    </td>

                    <td class="center">
                        {{ ucfirst($pinjaman->status) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty">
                        Tidak ada data pinjaman.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak melalui Sistem Informasi KoperasiKu</p>
    </div>

</body>
</html>

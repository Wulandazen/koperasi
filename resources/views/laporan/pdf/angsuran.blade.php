<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Angsuran KoperasiKu</title>

    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #1f4e79;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }

        .header h2 {
            color: #1f4e79;
            margin: 0 0 5px;
            font-size: 20px;
        }

        .header p {
            margin: 3px 0;
        }

        .filter {
            margin-bottom: 12px;
            line-height: 1.7;
        }

        .summary {
            width: 100%;
            margin-bottom: 15px;
            border-collapse: collapse;
        }

        .summary td {
            border: 1px solid #ddd;
            padding: 9px;
            width: 25%;
            text-align: center;
        }

        .summary strong {
            display: block;
            font-size: 13px;
            color: #1f4e79;
            margin-top: 5px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th {
            background: #1f4e79;
            color: white;
            padding: 8px 5px;
            border: 1px solid #1f4e79;
            text-align: center;
        }

        table.data td {
            border: 1px solid #ddd;
            padding: 7px 5px;
        }

        table.data tr:nth-child(even) {
            background: #f3f6f9;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .footer {
            margin-top: 18px;
            text-align: right;
            font-size: 8px;
            color: #666;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>KOPERASIKU</h2>
        <p>SISTEM INFORMASI MANAJEMEN KOPERASI</p>
        <h3>LAPORAN DATA ANGSURAN</h3>
    </div>

    <div class="filter">
        <strong>Periode:</strong>
        {{ request('dari') ? \Carbon\Carbon::parse(request('dari'))->format('d-m-Y') : 'Semua tanggal' }}
        s/d
        {{ request('sampai') ? \Carbon\Carbon::parse(request('sampai'))->format('d-m-Y') : 'Semua tanggal' }}
        <br>

        <strong>Status:</strong>
        {{ request('status') ? ucfirst(request('status')) : 'Semua status' }}
    </div>

    <table class="summary">
        <tr>
            <td>
                Jumlah Angsuran
                <strong>{{ number_format($rekap['jumlah'], 0, ',', '.') }}</strong>
            </td>
            <td>
                Total Tagihan
                <strong>Rp {{ number_format($rekap['tagihan'], 0, ',', '.') }}</strong>
            </td>
            <td>
                Total Dibayar
                <strong>Rp {{ number_format($rekap['dibayar'], 0, ',', '.') }}</strong>
            </td>
            <td>
                Total Denda
                <strong>Rp {{ number_format($rekap['denda'], 0, ',', '.') }}</strong>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Pinjaman</th>
                <th>Nama Anggota</th>
                <th>Angsuran Ke</th>
                <th>Jatuh Tempo</th>
                <th>Tagihan</th>
                <th>Dibayar</th>
                <th>Denda</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($angsurans as $index => $angsuran)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $angsuran->pinjaman->kode_pinjaman ?? '-' }}</td>
                    <td>{{ $angsuran->pinjaman->anggota->nama ?? '-' }}</td>
                    <td class="center">{{ $angsuran->angsuran_ke }}</td>
                    <td class="center">
                        {{ $angsuran->tanggal_jatuh_tempo
                            ? \Carbon\Carbon::parse($angsuran->tanggal_jatuh_tempo)->format('d-m-Y')
                            : '-' }}
                    </td>
                    <td class="right">
                        Rp {{ number_format($angsuran->nominal_tagihan, 0, ',', '.') }}
                    </td>
                    <td class="right">
                        Rp {{ number_format($angsuran->nominal_dibayar, 0, ',', '.') }}
                    </td>
                    <td class="right">
                        Rp {{ number_format($angsuran->denda, 0, ',', '.') }}
                    </td>
                    <td class="center">
                        {{ ucfirst(str_replace('_', ' ', $angsuran->status)) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="center">
                        Tidak ada data angsuran.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d-m-Y H:i:s') }}
        <br>
        KoperasiKu - Laporan Angsuran
    </div>

</body>
</html>

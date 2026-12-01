<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Simpanan KoperasiKu</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #1f4e79;
            padding-bottom: 10px;
        }

        .header h2 {
            margin: 0 0 5px;
            color: #1f4e79;
            font-size: 20px;
        }

        .header p {
            margin: 3px 0;
        }

        .info {
            margin-bottom: 15px;
            line-height: 1.6;
        }

        .summary {
            width: 100%;
            margin-bottom: 15px;
            border-collapse: collapse;
        }

        .summary td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
            width: 50%;
        }

        .summary strong {
            display: block;
            font-size: 14px;
            color: #1f4e79;
            margin-top: 4px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th {
            background-color: #1f4e79;
            color: white;
            padding: 8px 5px;
            border: 1px solid #1f4e79;
            text-align: center;
        }

        table.data td {
            padding: 7px 5px;
            border: 1px solid #ccc;
        }

        table.data tbody tr:nth-child(even) {
            background-color: #f2f6fa;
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
            font-size: 9px;
        }
    </style>
</head>

<body>

    {{-- HEADER --}}
    <div class="header">
        <h2>KOPERASIKU</h2>
        <p><strong>LAPORAN DATA SIMPANAN ANGGOTA</strong></p>
        <p>Sistem Informasi Manajemen Koperasi</p>
    </div>

    {{-- INFORMASI FILTER --}}
    <div class="info">
        <strong>Periode Laporan:</strong>
        {{ request('dari') ? \Carbon\Carbon::parse(request('dari'))->format('d-m-Y') : 'Semua tanggal' }}
        s/d
        {{ request('sampai') ? \Carbon\Carbon::parse(request('sampai'))->format('d-m-Y') : 'Semua tanggal' }}
        <br>

        <strong>Jenis Simpanan:</strong>
        {{ request('jenis') ? ucfirst(request('jenis')) : 'Semua jenis' }}
        <br>

        <strong>Status:</strong>
        {{ request('status') ? ucfirst(request('status')) : 'Semua status' }}
    </div>

    {{-- RINGKASAN --}}
    <table class="summary">
        <tr>
            <td>
                Total Transaksi Simpanan
                <strong>{{ $rekap['jumlah'] }}</strong>
            </td>

            <td>
                Total Simpanan Terverifikasi
                <strong>
                    Rp {{ number_format($rekap['nominal'], 0, ',', '.') }}
                </strong>
            </td>
        </tr>
    </table>

    {{-- TABEL DATA --}}
    <table class="data">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="17%">Kode Transaksi</th>
                <th width="13%">Tanggal</th>
                <th width="22%">Nama Anggota</th>
                <th width="13%">Jenis</th>
                <th width="17%">Nominal</th>
                <th width="14%">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($simpanans as $simpanan)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>

                    <td>{{ $simpanan->kode_transaksi }}</td>

                    <td class="center">
                        {{ \Carbon\Carbon::parse($simpanan->tanggal_transaksi)->format('d-m-Y') }}
                    </td>

                    <td>{{ $simpanan->anggota->nama ?? '-' }}</td>

                    <td class="center">
                        {{ ucfirst($simpanan->jenis) }}
                    </td>

                    <td class="right">
                        Rp {{ number_format($simpanan->nominal, 0, ',', '.') }}
                    </td>

                    <td class="center">
                        {{ ucfirst($simpanan->status) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="center">
                        Tidak ada data simpanan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        Dicetak pada:
        {{ now()->format('d-m-Y H:i:s') }}
        <br>
        KoperasiKu - Sistem Informasi Manajemen Koperasi
    </div>

</body>
</html>

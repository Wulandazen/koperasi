
<table>
    <thead>
        <tr>
            <th colspan="7">LAPORAN DATA SIMPANAN KOPERASIKU</th>
        </tr>
        <tr>
            <th>No</th>
            <th>Kode Transaksi</th>
            <th>Tanggal Transaksi</th>
            <th>Nama Anggota</th>
            <th>Jenis Simpanan</th>
            <th>Nominal</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($simpanans as $simpanan)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $simpanan->kode_transaksi }}</td>
                <td>{{ $simpanan->tanggal_transaksi }}</td>
                <td>{{ $simpanan->anggota->nama ?? '-' }}</td>
                <td>{{ ucfirst($simpanan->jenis) }}</td>
                <td>{{ $simpanan->nominal }}</td>
                <td>{{ ucfirst($simpanan->status) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7">Tidak ada data simpanan.</td>
            </tr>
        @endforelse
    </tbody>
</table>

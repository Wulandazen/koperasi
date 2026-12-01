<table>
    <thead>
        <tr>
            <th colspan="8">LAPORAN DATA PINJAMAN KOPERASIKU</th>
        </tr>
        <tr>
            <th>No</th>
            <th>Kode Pinjaman</th>
            <th>Tanggal Pengajuan</th>
            <th>Nama Anggota</th>
            <th>Nominal Pengajuan</th>
            <th>Nominal Disetujui</th>
            <th>Tenor (Bulan)</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($pinjamans as $pinjaman)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $pinjaman->kode_pinjaman }}</td>
                <td>{{ $pinjaman->tanggal_pengajuan }}</td>
                <td>{{ $pinjaman->anggota->nama ?? '-' }}</td>
                <td>{{ $pinjaman->nominal_pinjaman }}</td>
                <td>{{ $pinjaman->jumlah_disetujui ?? 0 }}</td>
                <td>{{ $pinjaman->tenor_bulan }}</td>
                <td>{{ ucfirst($pinjaman->status) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8">Tidak ada data pinjaman.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<table>
    <thead>
        <tr>
            <th colspan="9">LAPORAN DATA ANGSURAN KOPERASIKU</th>
        </tr>
        <tr>
            <th>No</th>
            <th>Kode Pinjaman</th>
            <th>Nama Anggota</th>
            <th>Angsuran Ke</th>
            <th>Tanggal Jatuh Tempo</th>
            <th>Nominal Tagihan</th>
            <th>Nominal Dibayar</th>
            <th>Denda</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($angsurans as $angsuran)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $angsuran->pinjaman->kode_pinjaman ?? '-' }}</td>
                <td>{{ $angsuran->pinjaman->anggota->nama ?? '-' }}</td>
                <td>{{ $angsuran->angsuran_ke }}</td>
                <td>{{ $angsuran->tanggal_jatuh_tempo }}</td>
                <td>{{ $angsuran->nominal_tagihan }}</td>
                <td>{{ $angsuran->nominal_dibayar }}</td>
                <td>{{ $angsuran->denda }}</td>
                <td>{{ ucfirst($angsuran->status) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="9">Tidak ada data angsuran.</td>
            </tr>
        @endforelse
    </tbody>
</table>

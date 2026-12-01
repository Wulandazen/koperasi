<?php

namespace App\Http\Controllers;

use App\Models\Pinjaman;
use App\Models\Simpanan;
use App\Models\Angsuran;
use Illuminate\Http\Request;

use App\Exports\PinjamanExport;
use App\Exports\SimpananExport;
use App\Exports\AngsuranExport;

use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    /**
     * LAPORAN PINJAMAN
     */
    public function pinjaman(Request $request)
    {
        $query = Pinjaman::with('anggota');

        if ($request->filled('dari')) {
            $query->whereDate('tanggal_pengajuan', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_pengajuan', '<=', $request->sampai);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pinjamans = $query
            ->latest('tanggal_pengajuan')
            ->paginate(10)
            ->withQueryString();

        $rekap = [
            'jumlah' => (clone $query)->count(),
            'pengajuan' => (clone $query)->sum('nominal_pinjaman'),
            'disetujui' => (clone $query)->sum('jumlah_disetujui'),
        ];

        return view('laporan.pinjaman', compact(
            'pinjamans',
            'rekap'
        ));
    }

    /**
     * LAPORAN SIMPANAN
     */
    public function simpanan(Request $request)
    {
        $query = Simpanan::with('anggota');

        if ($request->filled('dari')) {
            $query->whereDate('tanggal_transaksi', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_transaksi', '<=', $request->sampai);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        $simpanans = $query
            ->latest('tanggal_transaksi')
            ->paginate(10)
            ->withQueryString();

        $rekap = [
            'jumlah' => (clone $query)->count(),
            'nominal' => (clone $query)
                ->where('status', 'terverifikasi')
                ->sum('nominal'),
        ];

        return view('laporan.simpanan', compact(
            'simpanans',
            'rekap'
        ));
    }

    /**
     * LAPORAN ANGSURAN
     */
    public function angsuran(Request $request)
    {
        $query = Angsuran::with('pinjaman.anggota');

        if ($request->filled('dari')) {
            $query->whereDate('tanggal_jatuh_tempo', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_jatuh_tempo', '<=', $request->sampai);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $angsurans = $query
            ->latest('tanggal_jatuh_tempo')
            ->paginate(10)
            ->withQueryString();

        $rekap = [
            'jumlah' => (clone $query)->count(),
            'tagihan' => (clone $query)->sum('nominal_tagihan'),
            'dibayar' => (clone $query)->sum('nominal_dibayar'),
            'denda' => (clone $query)->sum('denda'),
        ];

        return view('laporan.angsuran', compact(
            'angsurans',
            'rekap'
        ));
    }

    /**
     * EKSPOR LAPORAN PINJAMAN KE EXCEL
     */
    public function exportPinjaman(Request $request)
    {
        return Excel::download(
            new PinjamanExport($request),
            'laporan-pinjaman.xlsx'
        );
    }

    /**
     * EKSPOR LAPORAN SIMPANAN KE EXCEL
     */
    public function exportSimpanan(Request $request)
    {
        return Excel::download(
            new SimpananExport($request),
            'laporan-simpanan.xlsx'
        );
    }

    /**
     * EKSPOR LAPORAN ANGSURAN KE EXCEL
     */
    public function exportAngsuran(Request $request)
    {
        return Excel::download(
            new AngsuranExport($request),
            'laporan-angsuran.xlsx'
        );
    }

    /**
     * CETAK LAPORAN PINJAMAN KE PDF
     */
    public function pdfPinjaman(Request $request)
    {
        $query = Pinjaman::with('anggota');

        if ($request->filled('dari')) {
            $query->whereDate('tanggal_pengajuan', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_pengajuan', '<=', $request->sampai);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pinjamans = (clone $query)
            ->latest('tanggal_pengajuan')
            ->get();

        $rekap = [
            'jumlah' => (clone $query)->count(),
            'pengajuan' => (clone $query)->sum('nominal_pinjaman'),
            'disetujui' => (clone $query)->sum('jumlah_disetujui'),
        ];

        $pdf = Pdf::loadView(
            'laporan.pdf.pinjaman',
            compact('pinjamans', 'rekap')
        );

        return $pdf
            ->setPaper('a4', 'landscape')
            ->download('laporan-pinjaman.pdf');
    }

    /**
     * CETAK LAPORAN SIMPANAN KE PDF
     */
    public function pdfSimpanan(Request $request)
    {
        $query = Simpanan::with('anggota');

        if ($request->filled('dari')) {
            $query->whereDate('tanggal_transaksi', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_transaksi', '<=', $request->sampai);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        $simpanans = (clone $query)
            ->latest('tanggal_transaksi')
            ->get();

        $rekap = [
            'jumlah' => (clone $query)->count(),
            'nominal' => (clone $query)
                ->where('status', 'terverifikasi')
                ->sum('nominal'),
        ];

        $pdf = Pdf::loadView(
            'laporan.pdf.simpanan',
            compact('simpanans', 'rekap')
        );

        return $pdf
            ->setPaper('a4', 'landscape')
            ->download('laporan-simpanan.pdf');
    }

    /**
     * CETAK LAPORAN ANGSURAN KE PDF
     */
    public function pdfAngsuran(Request $request)
    {
        $query = Angsuran::with('pinjaman.anggota');

        if ($request->filled('dari')) {
            $query->whereDate(
                'tanggal_jatuh_tempo',
                '>=',
                $request->dari
            );
        }

        if ($request->filled('sampai')) {
            $query->whereDate(
                'tanggal_jatuh_tempo',
                '<=',
                $request->sampai
            );
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $angsurans = (clone $query)
            ->latest('tanggal_jatuh_tempo')
            ->get();

        $rekap = [
            'jumlah' => (clone $query)->count(),
            'tagihan' => (clone $query)->sum('nominal_tagihan'),
            'dibayar' => (clone $query)->sum('nominal_dibayar'),
            'denda' => (clone $query)->sum('denda'),
        ];

        $pdf = Pdf::loadView(
            'laporan.pdf.angsuran',
            compact('angsurans', 'rekap')
        );

        return $pdf
            ->setPaper('a4', 'landscape')
            ->download('laporan-angsuran.pdf');
    }
}

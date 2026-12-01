<?php

namespace App\Exports;

use App\Models\Simpanan;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class SimpananExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithCustomStartCell,
    WithEvents,
    WithColumnWidths
{
    protected $request;
    protected $nomor = 0;

    public function __construct($request)
    {
        $this->request = $request;
    }

    private function query()
    {
        $query = Simpanan::with('anggota');

        if ($this->request->filled('dari')) {
            $query->whereDate('tanggal_transaksi', '>=', $this->request->dari);
        }

        if ($this->request->filled('sampai')) {
            $query->whereDate('tanggal_transaksi', '<=', $this->request->sampai);
        }

        if ($this->request->filled('status')) {
            $query->where('status', $this->request->status);
        }

        if ($this->request->filled('jenis')) {
            $query->where('jenis', $this->request->jenis);
        }

        return $query->latest('tanggal_transaksi');
    }

    public function collection(): Collection
    {
        return $this->query()->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Kode Transaksi',
            'Tanggal Transaksi',
            'Nama Anggota',
            'Jenis Simpanan',
            'Nominal',
            'Status',
        ];
    }

    public function map($simpanan): array
    {
        $this->nomor++;

        return [
            $this->nomor,
            $simpanan->kode_transaksi,
            $simpanan->tanggal_transaksi,
            $simpanan->anggota->nama ?? '-',
            ucfirst($simpanan->jenis),
            $simpanan->nominal,
            ucfirst($simpanan->status),
        ];
    }

    public function startCell(): string
    {
        return 'A6';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 8,
            'B' => 23,
            'C' => 21,
            'D' => 30,
            'E' => 20,
            'F' => 23,
            'G' => 20,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                $jumlah = $this->query()->count();

                $totalNominal = $this->query()
                    ->where('status', 'terverifikasi')
                    ->sum('nominal');

                $lastRow = 6 + $jumlah;

                // JUDUL
                $sheet->mergeCells('A1:G1');
                $sheet->setCellValue('A1', 'KOPERASIKU');

                $sheet->mergeCells('A2:G2');
                $sheet->setCellValue('A2', 'LAPORAN DATA SIMPANAN');

                // RINGKASAN
                $sheet->mergeCells('A3:C3');
                $sheet->setCellValue('A3', 'JUMLAH TRANSAKSI');

                $sheet->mergeCells('D3:G3');
                $sheet->setCellValue('D3', 'TOTAL SIMPANAN TERVERIFIKASI');

                $sheet->mergeCells('A4:C4');
                $sheet->setCellValue('A4', $jumlah);

                $sheet->mergeCells('D4:G4');
                $sheet->setCellValue('D4', $totalNominal);

                // JUDUL UTAMA
                $sheet->getStyle('A1:G1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 20,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '17365D'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->getRowDimension(1)->setRowHeight(35);

                // SUBJUDUL
                $sheet->getStyle('A2:G2')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 13,
                        'color' => ['rgb' => '17365D'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                    ],
                ]);

                // LABEL RINGKASAN
                $sheet->getStyle('A3:G3')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '4472C4'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                ]);

                // NILAI RINGKASAN
                $sheet->getStyle('A4:G4')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 12,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'D9EAF7'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->getStyle('D4:G4')
                    ->getNumberFormat()
                    ->setFormatCode('"Rp" #,##0');

                // HEADER TABEL
                $sheet->getStyle('A6:G6')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '17365D'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'FFFFFF'],
                        ],
                    ],
                ]);

                $sheet->getRowDimension(6)->setRowHeight(30);

                // FORMAT DATA
                if ($lastRow >= 7) {

                    $sheet->getStyle("A7:G{$lastRow}")
                        ->getAlignment()
                        ->setVertical(Alignment::VERTICAL_CENTER);

                    $sheet->getStyle("A7:G{$lastRow}")
                        ->getBorders()
                        ->getAllBorders()
                        ->setBorderStyle(Border::BORDER_THIN);

                    // WARNA BARIS SELANG-SELING
                    for ($row = 7; $row <= $lastRow; $row++) {

                        if ($row % 2 == 0) {
                            $sheet->getStyle("A{$row}:G{$row}")
                                ->getFill()
                                ->setFillType(Fill::FILL_SOLID);

                            $sheet->getStyle("A{$row}:G{$row}")
                                ->getFill()
                                ->getStartColor()
                                ->setRGB('EAF2F8');
                        }
                    }

                    // FORMAT RUPIAH
                    $sheet->getStyle("F7:F{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('"Rp" #,##0');

                    // FORMAT TANGGAL
                    $sheet->getStyle("C7:C{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('dd-mm-yyyy');

                    // RATA TENGAH
                    $sheet->getStyle("A7:A{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    $sheet->getStyle("E7:E{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    $sheet->getStyle("G7:G{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }

                // FILTER DAN FREEZE HEADER
                $sheet->setAutoFilter("A6:G{$lastRow}");
                $sheet->freezePane('A7');
            },
        ];
    }
}

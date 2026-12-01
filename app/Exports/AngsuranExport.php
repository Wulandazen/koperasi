<?php

namespace App\Exports;

use App\Models\Angsuran;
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

class AngsuranExport implements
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

    /**
     * Query data angsuran sesuai filter.
     */
    private function query()
    {
        $query = Angsuran::with('pinjaman.anggota');

        if ($this->request->filled('dari')) {
            $query->whereDate(
                'tanggal_jatuh_tempo',
                '>=',
                $this->request->dari
            );
        }

        if ($this->request->filled('sampai')) {
            $query->whereDate(
                'tanggal_jatuh_tempo',
                '<=',
                $this->request->sampai
            );
        }

        if ($this->request->filled('status')) {
            $query->where(
                'status',
                $this->request->status
            );
        }

        return $query->latest('tanggal_jatuh_tempo');
    }

    /**
     * Mengambil data angsuran.
     */
    public function collection(): Collection
    {
        return $this->query()->get();
    }

    /**
     * Judul kolom Excel.
     */
    public function headings(): array
    {
        return [
            'No',
            'Kode Pinjaman',
            'Nama Anggota',
            'Angsuran Ke',
            'Tanggal Jatuh Tempo',
            'Nominal Tagihan',
            'Nominal Dibayar',
            'Denda',
            'Status',
        ];
    }

    /**
     * Mengatur isi setiap baris.
     */
    public function map($angsuran): array
    {
        $this->nomor++;

        return [
            $this->nomor,
            $angsuran->pinjaman->kode_pinjaman ?? '-',
            $angsuran->pinjaman->anggota->nama ?? '-',
            $angsuran->angsuran_ke,
            $angsuran->tanggal_jatuh_tempo,
            $angsuran->nominal_tagihan,
            $angsuran->nominal_dibayar,
            $angsuran->denda,
            ucfirst($angsuran->status),
        ];
    }

    /**
     * Data dimulai dari baris keenam.
     */
    public function startCell(): string
    {
        return 'A6';
    }

    /**
     * Lebar kolom.
     */
    public function columnWidths(): array
    {
        return [
            'A' => 8,
            'B' => 23,
            'C' => 30,
            'D' => 15,
            'E' => 23,
            'F' => 22,
            'G' => 22,
            'H' => 18,
            'I' => 18,
        ];
    }

    /**
     * Mengatur tampilan Excel.
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                $jumlah = $this->query()->count();

                $totalTagihan = $this->query()
                    ->sum('nominal_tagihan');

                $totalDibayar = $this->query()
                    ->sum('nominal_dibayar');

                $totalDenda = $this->query()
                    ->sum('denda');

                $lastRow = 6 + $jumlah;

                // JUDUL UTAMA
                $sheet->mergeCells('A1:I1');
                $sheet->setCellValue('A1', 'KOPERASIKU');

                $sheet->mergeCells('A2:I2');
                $sheet->setCellValue('A2', 'LAPORAN DATA ANGSURAN');

                // RINGKASAN
                $sheet->mergeCells('A3:B3');
                $sheet->setCellValue('A3', 'JUMLAH ANGSURAN');

                $sheet->mergeCells('C3:D3');
                $sheet->setCellValue('C3', 'TOTAL TAGIHAN');

                $sheet->mergeCells('E3:F3');
                $sheet->setCellValue('E3', 'TOTAL DIBAYAR');

                $sheet->mergeCells('G3:I3');
                $sheet->setCellValue('G3', 'TOTAL DENDA');

                $sheet->mergeCells('A4:B4');
                $sheet->setCellValue('A4', $jumlah);

                $sheet->mergeCells('C4:D4');
                $sheet->setCellValue('C4', $totalTagihan);

                $sheet->mergeCells('E4:F4');
                $sheet->setCellValue('E4', $totalDibayar);

                $sheet->mergeCells('G4:I4');
                $sheet->setCellValue('G4', $totalDenda);

                // JUDUL UTAMA
                $sheet->getStyle('A1:I1')->applyFromArray([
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
                $sheet->getStyle('A2:I2')->applyFromArray([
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
                $sheet->getStyle('A3:I3')->applyFromArray([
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
                $sheet->getStyle('A4:I4')->applyFromArray([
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

                // FORMAT RUPIAH RINGKASAN
                foreach (['C4:D4', 'E4:F4', 'G4:I4'] as $range) {
                    $sheet->getStyle($range)
                        ->getNumberFormat()
                        ->setFormatCode('"Rp" #,##0');
                }

                // HEADER TABEL
                $sheet->getStyle('A6:I6')->applyFromArray([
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

                $sheet->getRowDimension(6)->setRowHeight(35);

                // FORMAT DATA
                if ($lastRow >= 7) {

                    $sheet->getStyle("A7:I{$lastRow}")
                        ->getAlignment()
                        ->setVertical(Alignment::VERTICAL_CENTER);

                    $sheet->getStyle("A7:I{$lastRow}")
                        ->getBorders()
                        ->getAllBorders()
                        ->setBorderStyle(Border::BORDER_THIN);

                    // WARNA BARIS SELANG-SELING
                    for ($row = 7; $row <= $lastRow; $row++) {

                        if ($row % 2 == 0) {
                            $sheet->getStyle("A{$row}:I{$row}")
                                ->getFill()
                                ->setFillType(Fill::FILL_SOLID);

                            $sheet->getStyle("A{$row}:I{$row}")
                                ->getFill()
                                ->getStartColor()
                                ->setRGB('EAF2F8');
                        }
                    }

                    // FORMAT RUPIAH
                    $sheet->getStyle("F7:H{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('"Rp" #,##0');

                    // FORMAT TANGGAL
                    $sheet->getStyle("E7:E{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('dd-mm-yyyy');

                    // RATA TENGAH
                    foreach (['A', 'D', 'E', 'I'] as $column) {
                        $sheet->getStyle("{$column}7:{$column}{$lastRow}")
                            ->getAlignment()
                            ->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    }
                }

                // FILTER DAN FREEZE HEADER
                $sheet->setAutoFilter("A6:I{$lastRow}");
                $sheet->freezePane('A7');
            },
        ];
    }
}

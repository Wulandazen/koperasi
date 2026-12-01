<?php

namespace App\Exports;

use App\Models\Pinjaman;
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
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class PinjamanExport implements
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
     * Query data pinjaman sesuai filter.
     */
    private function query()
    {
        $query = Pinjaman::with('anggota');

        if ($this->request->filled('dari')) {
            $query->whereDate(
                'tanggal_pengajuan',
                '>=',
                $this->request->dari
            );
        }

        if ($this->request->filled('sampai')) {
            $query->whereDate(
                'tanggal_pengajuan',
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

        return $query->latest('tanggal_pengajuan');
    }

    /**
     * Mengambil data pinjaman.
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
            'Tanggal Pengajuan',
            'Nama Anggota',
            'Nominal Pengajuan',
            'Nominal Disetujui',
            'Tenor (Bulan)',
            'Status',
        ];
    }

    /**
     * Mengatur isi setiap baris.
     */
    public function map($pinjaman): array
    {
        $this->nomor++;

        return [
            $this->nomor,
            $pinjaman->kode_pinjaman,
            $pinjaman->tanggal_pengajuan,
            $pinjaman->anggota->nama ?? '-',
            $pinjaman->nominal_pinjaman,
            $pinjaman->jumlah_disetujui ?? 0,
            $pinjaman->tenor_bulan,
            ucfirst($pinjaman->status),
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
     * Lebar setiap kolom.
     */
    public function columnWidths(): array
    {
        return [
            'A' => 8,
            'B' => 23,
            'C' => 20,
            'D' => 30,
            'E' => 23,
            'F' => 23,
            'G' => 17,
            'H' => 18,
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

                $totalPengajuan = $this->query()
                    ->sum('nominal_pinjaman');

                $totalDisetujui = $this->query()
                    ->sum('jumlah_disetujui');

                $lastRow = 6 + $jumlah;

                // JUDUL UTAMA
                $sheet->mergeCells('A1:H1');
                $sheet->setCellValue('A1', 'KOPERASIKU');

                $sheet->mergeCells('A2:H2');
                $sheet->setCellValue('A2', 'LAPORAN DATA PINJAMAN');

                // RINGKASAN
                $sheet->mergeCells('A3:B3');
                $sheet->setCellValue('A3', 'JUMLAH PINJAMAN');

                $sheet->mergeCells('C3:D3');
                $sheet->setCellValue('C3', 'TOTAL PENGAJUAN');

                $sheet->mergeCells('E3:F3');
                $sheet->setCellValue('E3', 'TOTAL DISETUJUI');

                $sheet->mergeCells('G3:H3');
                $sheet->setCellValue('G3', 'TANGGAL CETAK');

                $sheet->mergeCells('A4:B4');
                $sheet->setCellValue('A4', $jumlah);

                $sheet->mergeCells('C4:D4');
                $sheet->setCellValue('C4', $totalPengajuan);

                $sheet->mergeCells('E4:F4');
                $sheet->setCellValue('E4', $totalDisetujui);

                $sheet->mergeCells('G4:H4');
                $sheet->setCellValue('G4', now()->format('d-m-Y H:i'));

                // JUDUL UTAMA
                $sheet->getStyle('A1:H1')->applyFromArray([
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
                $sheet->getStyle('A2:H2')->applyFromArray([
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
                $sheet->getStyle('A3:H3')->applyFromArray([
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
                $sheet->getStyle('A4:H4')->applyFromArray([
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

                // HEADER TABEL
                $sheet->getStyle('A6:H6')->applyFromArray([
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

                    $sheet->getStyle("A7:H{$lastRow}")
                        ->getAlignment()
                        ->setVertical(Alignment::VERTICAL_CENTER);

                    $sheet->getStyle("A7:H{$lastRow}")
                        ->getBorders()
                        ->getAllBorders()
                        ->setBorderStyle(Border::BORDER_THIN);

                    // Baris selang-seling
                    for ($row = 7; $row <= $lastRow; $row++) {

                        if ($row % 2 == 0) {
                            $sheet->getStyle("A{$row}:H{$row}")
                                ->getFill()
                                ->setFillType(Fill::FILL_SOLID);

                            $sheet->getStyle("A{$row}:H{$row}")
                                ->getFill()
                                ->getStartColor()
                                ->setRGB('EAF2F8');
                        }
                    }

                    // Format rupiah
                    $sheet->getStyle("E7:F{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('"Rp" #,##0');

                    // Format tanggal
                    $sheet->getStyle("C7:C{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('dd-mm-yyyy');

                    // Rata tengah
                    $sheet->getStyle("A7:A{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    $sheet->getStyle("G7:H{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }

                // FORMAT RINGKASAN NOMINAL
                $sheet->getStyle('C4:D4')
                    ->getNumberFormat()
                    ->setFormatCode('"Rp" #,##0');

                $sheet->getStyle('E4:F4')
                    ->getNumberFormat()
                    ->setFormatCode('"Rp" #,##0');

                // FILTER DAN FREEZE HEADER
                $sheet->setAutoFilter("A6:H{$lastRow}");
                $sheet->freezePane('A7');
            },
        ];
    }
}

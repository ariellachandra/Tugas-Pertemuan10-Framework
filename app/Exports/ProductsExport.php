<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ProductsExport implements FromCollection, WithHeadings, WithEvents
{
    public function collection()
    {
        return Product::select('id', 'product_name', 'unit', 'information', 'qty', 'producer', 'created_at')->get();
    }

    public function headings(): array
    {
        return [
            'ID Produk',
            'Nama Produk',
            'Unit',
            'Deskripsi',
            'Stok',
            'Supplier',
            'Tanggal Barang Masuk',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->insertNewRowBefore(1, 5);

                $drawing = new Drawing();
                $drawing->setName('Logo');
                $drawing->setDescription('Company Logo');
                $drawing->setPath(public_path('images/logo.png'));
                $drawing->setHeight(65);
                $drawing->setCoordinates('A1');
                $drawing->setOffsetX(5);
                $drawing->setOffsetY(10);
                $drawing->setWorksheet($sheet);

                $firstDate = Product::min('created_at');
                $lastDate = Product::max('created_at');
                $periode = "Periode: " . date('d F Y', strtotime($firstDate)) . " s/d " . date('d F Y', strtotime($lastDate));

                $sheet->setCellValue('A1', 'PT. CHANDRA JAYA ABADI');
                $sheet->setCellValue('A2', 'Rekap Laporan Stok Barang Gudang');
                $sheet->setCellValue('A3', $periode);

                $sheet->mergeCells('A1:H1');
                $sheet->mergeCells('A2:H2');
                $sheet->mergeCells('A3:H3');

                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
                $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14)->getColor()->setARGB('FFB00000');
                $sheet->getStyle('A3')->getFont()->setItalic(true)->setSize(12);
                $sheet->getStyle('A1:A3')->getAlignment()->setHorizontal('center');

                $headerRow = 6;
                $highestColumn = $sheet->getHighestColumn();
                $highestRow = $sheet->getHighestRow();

                $sheet->getStyle("A{$headerRow}:{$highestColumn}{$headerRow}")
                    ->getFont()->setBold(true);

                $sheet->getStyle("A{$headerRow}:{$highestColumn}{$highestRow}")
                    ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

                $sheet->getStyle("A{$headerRow}:B{$highestRow}")
                    ->getAlignment()->setHorizontal('center');

                foreach (range('A', $highestColumn) as $col) {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }

                $footerStart = $highestRow + 2;
                $sheet->setCellValue("A{$footerStart}", "* Daftar ini memuat informasi stok barang beserta supplier dan tanggal masuk");
                $sheet->mergeCells("A{$footerStart}:H{$footerStart}");

                $footerStart += 3;
                $sheet->setCellValue("A{$footerStart}", "Diketahui Oleh,");
                $sheet->mergeCells("A{$footerStart}:C{$footerStart}");
                $sheet->setCellValue("F{$footerStart}", "Dibuat Oleh,");
                $sheet->mergeCells("F{$footerStart}:H{$footerStart}");

                $lineRow = $footerStart + 4;
                $sheet->getStyle("A{$lineRow}")
                    ->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
                $sheet->getStyle("F{$lineRow}")
                    ->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);

                $sheet->setCellValue("A" . ($lineRow), "Kepala Gudang");
                $sheet->setCellValue("F" . ($lineRow), "Admin Logistik");

                $sheet->getStyle("A{$lineRow}:C" . ($lineRow + 1))->getAlignment()->setHorizontal('center');
                $sheet->getStyle("F{$lineRow}:H" . ($lineRow + 1))->getAlignment()->setHorizontal('center');
            },
        ];
    }
}

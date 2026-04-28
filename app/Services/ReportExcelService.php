<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ReportExcelService
{
    /**
     * Generate an Excel spreadsheet for invoice reports.
     *
     * @param \Illuminate\Support\Collection|\Illuminate\Database\Eloquent\Collection $invoices
     * @param \Illuminate\Support\Collection $insurances
     * @param string $title
     * @return Spreadsheet
     */
    public function generateInvoiceReport($invoices, $insurances, $title = 'LAPORAN TRANSAKSI')
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // 1. Report Title
        $sheet->setCellValue('A1', strtoupper($title));
        $sheet->mergeCells('A1:H1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // 2. Generation Date
        $sheet->setCellValue('A2', 'Tanggal Cetak: ' . now()->format('d/m/Y H:i'));
         $sheet->mergeCells('A2:H2');
        $sheet->getStyle('A2')->getFont()->setItalic(true);

        // 3. Table Header
        $headers = ['No', 'No. Invoice', 'Pasien', 'Asuransi', 'Total Bayar', 'Status', 'Tanggal', 'Kasir'];
        $sheet->fromArray($headers, NULL, 'A4');

        // Style Header
        $headerRange = 'A4:H4';
        $sheet->getStyle($headerRange)->getFont()->setBold(true);
        $sheet->getStyle($headerRange)->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFE2E8F0');

        // 4. Data Rows
        $row = 5;
        foreach ($invoices as $index => $invoice) {
            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, $invoice->invoice_number);
            $sheet->setCellValue('C' . $row, $invoice->patient_name);
            $sheet->setCellValue('D' . $row, $insurances->get($invoice->insurance_id)['name'] ?? 'Umum/Mandiri');
            $sheet->setCellValue('E' . $row, $invoice->total_after_discount);
            $sheet->setCellValue('F' . $row, strtoupper($invoice->status));
            $sheet->setCellValue('G' . $row, $invoice->created_at->format('d/m/Y H:i'));
            $sheet->setCellValue('H' . $row, $invoice->user->name ?? '-');
            $row++;
        }

        // 5. Auto size columns
        foreach (range('A', 'H') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        return $spreadsheet;
    }
}

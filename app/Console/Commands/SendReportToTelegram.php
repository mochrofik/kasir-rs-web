<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Services\ChatbotTelegramService;
use App\Services\ReportExcelService;
use App\Services\RSApiService;
use Illuminate\Console\Command;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class SendReportToTelegram extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-report-to-telegram';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send report to Telegram ';

    /**
     * Execute the console command.
     */
    public function handle(RSApiService $rsApiService, ChatbotTelegramService $chatbotTelegramService, ReportExcelService $reportExcelService)
    {

        try {
            $invoices = Invoice::with('user')
                ->whereDate('created_at', now()->yesterday())
                ->latest()
                ->get();

            $tgl = now()->yesterday();

            $insurances = collect($rsApiService->getInsurance())->keyBy('id');

            $message = "📢 *Laporan Transaksi " . $tgl->format('d/m/Y') . "*\n
Halo,

Berikut terlampir laporan transaksi harian RS Delta Surya untuk periode **" . $tgl->format('d/m/Y') . "**
(Kemarin).

Laporan ini mencakup ringkasan seluruh data invoice yang telah diproses, lengkap dengan status pembayaran dan
rincian kasir. Silakan unduh lampiran Excel di bawah ini untuk melihat detail lengkap transaksi.

Terima kasih,<br>
            ";

            // Generate Excel using Service
            $title = 'Laporan Transaksi ' . now()->yesterday()->format('d/m/Y');
            $spreadsheet = $reportExcelService->generateInvoiceReport($invoices, $insurances, $title);

            // Save Temporary File
            $fileName = 'Laporan Transaksi ' . now()->yesterday()->format('Y-m-d') . '.xlsx';
            $tempPath = storage_path('app/' . $fileName);

            $writer = new Xlsx($spreadsheet);
            $writer->save($tempPath);


            $chatbotTelegramService->sendMessage($message, $tempPath, $fileName);
        } catch (\Throwable $e) {
            $this->error('Failed to send report to Telegram: ' . $e->getMessage());
        }
    }
}

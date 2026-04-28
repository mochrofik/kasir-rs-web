<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Services\RSApiService;
use App\Services\ReportExcelService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\DailyInvoiceReport;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Log;

class SendDailyInvoiceReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'report:daily-invoice';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate and send daily invoice report Excel to email';

    /**
     * Execute the console command.
     */
    public function handle(RSApiService $rsApiService, ReportExcelService $reportExcelService)
    {
        $this->info('Starting Daily Invoice Report Generation...');
        Log::info('Cronjob started: SendDailyInvoiceReport');

        try {
            $receiverEmail = env('REPORT_RECEIVER_EMAIL', 'mochrofik9@gmail.com');

            $invoices = Invoice::with('user')
                ->whereDate('created_at', now()->yesterday())
                ->latest()
                ->get();


            $insurances = collect($rsApiService->getInsurance())->keyBy('id');

            // Generate Excel using Service
            $title = 'Laporan Transaksi  - ' . now()->yesterday()->format('d/m/Y');
            $spreadsheet = $reportExcelService->generateInvoiceReport($invoices, $insurances, $title);

            // Save Temporary File
            $fileName = 'Laporan Transaksi  ' . now()->yesterday()->format('Y-m-d') . '.xlsx';
            $tempPath = storage_path('app/' . $fileName);
            
            $writer = new Xlsx($spreadsheet);
            $writer->save($tempPath);

            // Send Email
            Mail::to($receiverEmail)->send(new DailyInvoiceReport($tempPath, $fileName, $invoices, $insurances));

            if (file_exists($tempPath)) {
                unlink($tempPath);
            }

            $this->info("Daily report sent successfully to {$receiverEmail}");
            Log::info("Daily report sent successfully to {$receiverEmail}");

        } catch (\Exception $e) {
            $this->error('Failed to send daily report: ' . $e->getMessage());
            Log::error('Cronjob failed: ' . $e->getMessage());
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Services\InvoiceFilterService;
use App\Services\LogActivityService;
use App\Services\ReportExcelService;
use App\Services\RSApiService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HistoryBillingController extends Controller
{
    protected $rsApiService;
    protected $filterService;
    protected $excelService;
    protected $logActivityService;

    public function __construct(RSApiService $rsApiService, InvoiceFilterService $filterService, ReportExcelService $excelService, LogActivityService $logActivityService)
    {
        $this->rsApiService = $rsApiService;
        $this->filterService = $filterService;
        $this->excelService = $excelService;
        $this->logActivityService = $logActivityService;
    }

    public function index(Request $request)
    {
        $query = Invoice::query();

        $this->filterService->apply($query, $request->all());

        $invoices = $query->latest()->paginate(10);
        
        $insurances = collect($this->rsApiService->getInsurance())->keyBy('id');

        return view('history-billings.index', compact('invoices', 'insurances'));
    }

    public function exportExcel(Request $request)
    {
        $query = Invoice::query();

        $this->filterService->apply($query, $request->all());

        $invoices = $query->with('user')->latest()->get();
        $insurances = collect($this->rsApiService->getInsurance())->keyBy('id');

        $spreadsheet = $this->excelService->generateInvoiceReport($invoices, $insurances, 'LAPORAN TRANSAKSI - RS DELTA SURYA');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $fileName = 'Data-Invoice-' . now()->format('YmdHis') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="'. $fileName .'"');
        $writer->save('php://output');

        LogActivityService::log(
            'invoice',
            'export',
            'Mengekspor laporan invoice ke Excel',
            [],
            ['filters' => $request->all(), 'count' => $invoices->count()]
        );
        exit;
    }

    public function edit($id)
    {
        $invoice = Invoice::with('details')->findOrFail($id);

        if ($invoice->status == 'paid') {
            return redirect()->route('history-billings.index')->with('error', 'Tagihan yang sudah lunas tidak dapat diubah.');
        }

        $insurances = $this->rsApiService->getInsurance() ?? [];
        $procedures = $this->rsApiService->getProcedures() ?? [];
        $vouchers = \App\Models\Voucher::where('end_date', '>=', now())
            ->orWhereNull('end_date')
            ->get();

        return view('history-billings.edit', compact('invoice', 'insurances', 'procedures', 'vouchers'));
    }

    public function update(Request $request, $id)
    {
        $invoice = Invoice::findOrFail($id);
        $old = Invoice::with('user', 'details')->where('id', $invoice->id)->first();

        if ($invoice->status == 'paid') {
            return redirect()->route('history-billings.index')->with('error', 'Tagihan yang sudah lunas tidak dapat diubah.');
        }

       $request->validate([
            'patient_name' => 'required|string',
            'insurance_id' => 'required',
            'details' => 'required|array|min:1',
        ]);

        try {
            DB::beginTransaction();

            $procedures = collect($this->rsApiService->getProcedures())->keyBy('id');
            
            if ($request->filled('voucher_id')) {
                $voucher = \App\Models\Voucher::find($request->voucher_id);
            }

            $invoice->update([
                'patient_name' => $request->patient_name,
                'insurance_id' => $request->insurance_id,
                'voucher_id' => $request->voucher_id,
                'voucher_name' => isset($voucher) ? $voucher->name : null,
                'total_before_discount' => $request->total_before_discount,
                'discount_amount' => $request->discount_amount,
                'total_after_discount' => $request->total_after_discount,
                'status' => 'pending', // Reset to pending if it was cancelled
            ]);


            // Delete old details and recreate
            $invoice->details()->delete();

            foreach ($request->details as $detail) {
                $procedure = $procedures->get($detail['procedure_id']);
                
                $invoice->details()->create([
                    'procedure_id' => $detail['procedure_id'],
                    'procedure_name' => $procedure ? $procedure['name'] : 'Tindakan Tidak Diketahui',
                    'procedure_price_id' => $detail['procedure_price_id'],
                    'price' => $detail['price'],
                ]);
            }

            LogActivityService::log(
                'invoice',
                'update',
                'Memperbarui invoice: ' . $invoice->invoice_number,
                $old->toArray(),
                $invoice->load('details')->toArray()
            );

            DB::commit();

            return redirect()->route('history-billings.index')->with('success', 'Tagihan #' . $invoice->invoice_number . ' berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui tagihan: ' . $e->getMessage());
        }
    }

    public function markAsPaid($id)
    {
        $invoice = Invoice::findOrFail($id);
        $old = Invoice::with('user', 'details')->where('id', $invoice->id)->first();
        
        if ($invoice->status == 'paid') {
            return back()->with('error', 'Tagihan ini sudah lunas.');
        }

        $invoice->update(['status' => 'paid']);
        LogActivityService::log(
            'invoice',
            'mark-as-paid',
            'Menandai invoice sebagai lunas: ' . $invoice->invoice_number,
            $old->toArray(),
            $invoice->toArray()
        );


        return back()->with('success', 'Tagihan #' . $invoice->invoice_number . ' berhasil ditandai sebagai LUNAS!');
    }

    public function show($id)
    {
        $invoice = Invoice::with('details')->findOrFail($id);
        $insurances = collect($this->rsApiService->getInsurance())->keyBy('id');
        
        $invoice->insurance_name = $insurances->get($invoice->insurance_id)['name'] ?? 'Umum/Mandiri';
        
        return response()->json($invoice);
    }

    public function cancel($id)
    {
        $invoice = Invoice::findOrFail($id);
        $old = Invoice::with('user', 'details')->where('id', $invoice->id)->first();
        
        if ($invoice->status == 'paid') {
            return back()->with('error', 'Tagihan yang sudah lunas tidak dapat dibatalkan.');
        }

        $invoice->update(['status' => 'cancelled']);

        LogActivityService::log(
            'invoice',
            'cancel',
            'Membatalkan invoice: ' . $invoice->invoice_number,
            $old->toArray(),
            $invoice->toArray()
        );

        return back()->with('success', 'Tagihan #' . $invoice->invoice_number . ' berhasil dibatalkan!');
    }

    public function print($id)
    {
        $invoice = Invoice::with(['details', 'user'])->findOrFail($id);
        $insurances = collect($this->rsApiService->getInsurance())->keyBy('id');
        $invoice->insurance_name = $insurances->get($invoice->insurance_id)['name'] ?? 'Umum/Mandiri';

        $pdf = Pdf::loadView('history-billings.print', compact('invoice'));

        LogActivityService::log(
            'invoice',
            'print',
            'Mencetak PDF invoice: ' . $invoice->invoice_number,
            [],
            ['invoice_id' => $invoice->id]
        );
        
        return $pdf->stream('Invoice-' . str_replace('/', '-', $invoice->invoice_number) . '.pdf');
    }
}
